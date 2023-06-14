<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$con = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

// Проверяем, удалось ли подключиться к базе данных
if (!$con) {
    die('Ошибка подключения: ' . mysqli_connect_error());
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

$field = mysqli_real_escape_string($con, $_POST['field']);
$value = mysqli_real_escape_string($con, $_POST['value']);

// Проверяем, есть ли уже запись с таким СНИЛС
$sql = "SELECT * FROM patientdb WHERE snils = '{$snils}'";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) == 0) {
    // Если записи нет, добавляем новую
    $sql = "INSERT INTO patientdb SET snils = '{$snils}', {$field} = '{$value}'";
    $result = mysqli_query($con, $sql);
} else {
    // Если запись уже есть, обновляем ее
    $sql = "UPDATE patientdb SET $field = '$value' WHERE snils = '{$snils}'";
    $result = mysqli_query($con, $sql);
} 

if ($result) {
    echo json_encode(array('success' => 'Данные сохранены'));
} else {
    echo json_encode(array('error' => 'Ошибка сохранения данных: ' . mysqli_error($con)));
}

mysqli_close($con);
?>