<?php
// данные для подключения к базе данных
$dbserver = 'localhost';
$dbuser = 'collector';
$dbpassword = 'connector';
$dbname = 'soprdb';

// подключаемся к базе данных
$conn = new mysqli($dbserver, $dbuser, $dbpassword, $dbname);

// проверяем соединение на ошибки
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}
// получаем значение месяца из формы
$month = $_POST['month'];

// задаем запрос на выборку данных
$sql = "SELECT * FROM patientdb WHERE MONTH(appoint1) = $month";

/* готовим выражение запроса для экранирования данных
$stmt = $conn->prepare($sql);

// получаем значение месяца из формы
$month = $_POST['month'];

// приводим значение к формату год-месяц
$month_year = date("Y-m", strtotime($month));

// привязываем значение к параметру запроса
$stmt->bind_param("s", $month_year);

// выполняем запрос
$stmt->execute();

// получаем результат запроса в виде набора строк
$result = $stmt->get_result(); */
// выполняем запрос к базе данных

$result = mysqli_query($conn, $sql);
// выводим таблицу
echo "<table>";
echo "<tr><th>СНИЛС</th><th>ИМЯ</th><th>ТЕЛЕФОН</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row["snils"] . "</td><td>" . $row["patientname"] . "</td><td>" . $row["phone"] . "</td></tr>";
}
echo "</table>";


?>