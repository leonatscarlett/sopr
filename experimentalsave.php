<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

if ($con->connect_error) {
    die("Ошибка подключения к базе данных: " . $con->connect_error);
}

// Проверяем, не пустое ли значение snils
$snils = isset($_POST['snils']) ? mysqli_real_escape_string($con, $_POST['snils']) : '';
if (empty($snils)) {
    die(json_encode(array('error' => 'Пустое значение СНИЛС')));
}

// Проверяем, что переменная $snils содержит 11 символов
if (strlen($snils) != 11) {
    die(json_encode(array('error' => 'Неверное количество символов в СНИЛС')));
}

$fieldName = mysqli_real_escape_string($con, $_POST['fieldName']);
$fieldValue = mysqli_real_escape_string($con, $_POST['fieldValue']);

// Проверяем, существует ли столбец с таким именем
$query = "SELECT COUNT(*) AS columnCount FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'soprdb' AND TABLE_NAME = 'patientdb' AND COLUMN_NAME = '$fieldName'";
$result = $con->query($query);
$row = $result->fetch_assoc();
$columnCount = $row['columnCount'];

if ($columnCount == 0) { // Если столбец не существует, добавляем его
    // Вставляем новый столбец перед колонкой snils
    $alterQuery = "ALTER TABLE patientdb ADD COLUMN $fieldName TEXT DEFAULT NULL";
    $columnIndex = array_search('snils', $columns);

    if ($columnIndex !== false) {
        $alterQuery .= " AFTER `" . $columns[$columnIndex - 1] . "`";
    }

    if ($con->query($alterQuery) === TRUE) {
        echo "Столбец успешно добавлен.";
    } else {
        echo "Ошибка при добавлении столбца: " . $con->error;
    }
} else {
    echo "Столбец с таким именем уже существует.";
}

// Проверяем, есть ли уже запись с таким СНИЛС
$query = "SELECT * FROM patientdb WHERE snils = '$snils'";
$result = mysqli_query($con, $query);
if (mysqli_num_rows($result) == 0) {
    // Если записи нет, добавляем новую
    $sql = "INSERT INTO patientdb (snils, `$fieldName`) VALUES ('$snils', '$fieldValue')";
    $result = mysqli_query($con, $sql);
} else {
    // Если запись уже есть, обновляем ее
    $sql = "UPDATE patientdb SET `$fieldName` = '$fieldValue' WHERE snils = '$snils'";
    $result = mysqli_query($con, $sql);
}

if ($result) {
    echo json_encode(array('success' => 'Данные сохранены'));
} else {
    echo json_encode(array('error' => 'Ошибка сохранения данных: ' . mysqli_error($con)));
}

mysqli_close($con);  
?>