<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

// Проверяем соединение
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
  }
  
  $fieldName = $_POST['fieldName'];
  $fieldValue = $_POST['fieldValue'];
  
  $query = "UPDATE eventTable SET $fieldName = '$fieldValue'";
  $result = $conn->query($query);
  
  if ($result === TRUE) {
    echo "Данные успешно обновлены";
  } else {
    echo "Ошибка обновления данных: " . $conn->error;
  }
  
  // Закрываем соединение с базой данных
  $conn->close();
  ?>
  