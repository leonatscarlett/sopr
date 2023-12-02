<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

if ($con->connect_error) {
    mysqli_set_charset($con, "utf8");
    die("Ошибка подключения к базе данных: " . $con->connect_error);
}

// Проверяем, не пустое ли значение snils
$snils = isset($_POST['snils']) ? mysqli_real_escape_string($con, $_POST['snils']) : '';
if (empty($snils)) {
    mysqli_set_charset($con, "utf8");
    die(json_encode(array('error' => 'Пустое значение СНИЛС')));
}

// Проверяем, что переменная $snils содержит 11 символов
if (strlen($snils) != 11) {
    mysqli_set_charset($con, "utf8");
    die(json_encode(array('error' => 'Неверное количество символов в СНИЛС')));
}

$fieldName = mysqli_real_escape_string($con, $_POST['fieldName']);
$fieldValue = mysqli_real_escape_string($con, $_POST['fieldValue']);

// Проверяем, существует ли столбец в таблице
$query = "SHOW COLUMNS FROM patientdb";
$result = $con->query($query);
$columns = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
}

if (in_array('snils', $columns)) {
    $columnIndex = array_search('snils', $columns);
    
    // Вставляем новый столбец перед колонкой snils
    $alterQuery = "ALTER TABLE patientdb ADD COLUMN `$fieldName` TEXT DEFAULT NULL AFTER `" . $columns[$columnIndex - 1] . "`";
} else {
    // Если колонки snils нет, просто добавляем новый столбец в конец
    $alterQuery = "ALTER TABLE patientdb ADD COLUMN `$fieldName` TEXT DEFAULT NULL";
}

$con->query($alterQuery) === TRUE;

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
    mysqli_set_charset($con, "utf8");
    echo json_encode(array('success' => 'Данные сохранены'));
} else {
    mysqli_set_charset($con, "utf8");
    echo json_encode(array('error' => 'Ошибка сохранения данных: ' . mysqli_error($con)));
}

mysqli_close($con);  
?>