<?php

// подключаемся к базе данных
$dbserver = 'localhost';
$dbuser = 'collector';
$dbpassword = 'connector';
$dbname = 'soprdb';
$mysqli = new mysqli($dbserver, $dbuser, $dbpassword, $dbname);
if(mysqli_connect_errno()) {
 echo "Failed to connect to MySQL: " . mysqli_connect_error();
 exit();
}

// получаем snils из запроса
$snils = $_POST['snils'];

// получаем даты посещений из базы данных и записываем их в массив
$query = "SELECT appoint1, appoint2, appoint3, appoint4, appoint5, appoint6, appoint7, came1, came2, came3, came4, came5, came6, came7 FROM patientdb WHERE snils='$snils'";
$result = $mysqli->query($query);
$data = array();
if($result->num_rows == 1) {
 $row = $result->fetch_assoc();
 for($i = 1; $i <= 7; $i++) {
  $data['appoint'.$i] = $row['appoint'.$i];
  $data['came'.$i] = $row['came'.$i];
 }
}

// закрываем соединение с базой данных
$mysqli->close();

// отправляем массив с датами обратно на клиент
echo json_encode($data);

?>