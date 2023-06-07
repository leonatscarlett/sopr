<?php
$con = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');
if (!$con) {
  die('Ошибка подключения: ' . mysqli_connect_error());
}

$snils = mysqli_real_escape_string($con, $_POST['snils']);
$field = mysqli_real_escape_string($con, $_POST['field']);
$value = mysqli_real_escape_string($con, $_POST['value']);

$sql = "UPDATE `patientdb` SET `$field` = '$value' WHERE `snils` = '{$snils}'";
$result = mysqli_query($con, $sql);

if ($result) {
  echo json_encode(array('success' => 'Данные сохранены'));
} else {
  echo json_encode(array('error' => 'Ошибка сохранения данных'));
}

mysqli_close($con);
?>