<?php
$con = mysqli_connect('localhost', 'collector', 'connector', 'patientdb');
if (!$con) {
  die('Ошибка подключения: ' . mysqli_connect_error());
}

$snils = mysqli_real_escape_string($con, $_POST['snils']);

$sql = "SELECT `appoint1`, `came1`, `appoint2`, `came2`, `appoint3`, `came3`,
        `appoint4`, `came4`, `appoint5`, `came5`, `appoint6`, `came6`,
        `appoint7`, `came7` FROM `soprdb` WHERE `snils` = '{$snils}'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
  $data = mysqli_fetch_assoc($result);
  echo json_encode($data);
} else {
  echo json_encode(array('error' => 'Нет данных'));
}

mysqli_close($con);
?>