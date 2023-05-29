<?php
// Подключение к базе данных

$conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

// Проверка подключения к базе данных
if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Получение значения уникального ID из запроса POST
$snilss = $_POST['snilss'];

// SQL-запрос для получения информации по ID
$sql = "SELECT * FROM patientdb WHERE snils = $snilss";

// Выполнение запроса
$result = mysqli_query($conn, $sql);

// Проверка наличия результатов выполнения запроса
if (mysqli_num_rows($result) > 0) {
  // Вывод информации на страницу
  while($row = mysqli_fetch_assoc($result)) {
    echo "Имя: " . $row["patientname"] . "<br>";
    echo "СНИЛС: " . $row["snils"] . "<br>";
    echo "Номер телефона: " . $row["phone"] . "<br>";
    // добавить другие поля, если необходимо
  }
} else {
  echo "0 результатов";
}

// Закрытие подключения к базе данных
mysqli_close($conn);
?>