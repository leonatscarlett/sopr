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
  
  // Проверяем, существует ли столбец в таблице
  $query = "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = '$soprdb' AND TABLE_NAME = 'patientdb' AND COLUMN_NAME = '$fieldName'";
  $result = $conn->query($query);
  $rowCount = $result->fetch_array()[0];
  
  if ($rowCount == 0) {
    // Если столбца нет, создаем его
    $alterQuery = "ALTER TABLE eventTable ADD COLUMN $fieldName VARCHAR(255) DEFAULT NULL";
    $conn->query($alterQuery);
  }
  
  // Выполняем операцию обновления
  $updateQuery = "UPDATE eventTable SET $fieldName = '$fieldValue'";
  $updateResult = $conn->query($updateQuery);
  
  if ($updateResult === TRUE) {
    echo "Данные успешно обновлены";
  } else {
    echo "Ошибка обновления данных: " . $conn->error;
  }
  
  // Закрываем соединение с базой данных
  $conn->close();
  ?>
  