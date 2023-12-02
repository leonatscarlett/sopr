<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}

$fieldName = $_POST['fieldName'];
$fieldValue = $_POST['fieldValue'];

// Проверяем, существует ли столбец в таблице
$query = "SHOW COLUMNS FROM patientdb";
$result = $conn->query($query);
$columns = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
}

if (in_array('snils', $columns)) {
    $columnIndex = array_search('snils', $columns);
    
    // Вставляем новый столбец перед колонкой snils
    $alterQuery = "ALTER TABLE patientdb ADD COLUMN $fieldName TEXT DEFAULT NULL AFTER `" . $columns[$columnIndex - 1] . "`";
} else {
    // Если колонки snils нет, просто добавляем новый столбец в конец
    $alterQuery = "ALTER TABLE patientdb ADD COLUMN $fieldName TEXT DEFAULT NULL";
}

$conn->query($alterQuery);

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

  