<?php
$con = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');
if (!$con) {
  die('Ошибка подключения: ' . mysqli_connect_error());
}

$snils = mysqli_real_escape_string($con, $_POST['snils']);

$sql = "SELECT * FROM `patientdb` WHERE `snils` = '{$snils}'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
  $data = mysqli_fetch_assoc($result);
  echo json_encode($data);
} else {
  echo json_encode(array('error' => 'Нет данных'));
}

mysqli_close($con);
?>