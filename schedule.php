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
// задаем запрос на выборку данных
$sql = "SELECT * FROM patientdb WHERE MONTH(CASE WHEN appoint1 IS NULL THEN DATE ('1900-01-01') ELSE appoint1 END) =? AND YEAR(CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END) =? ORDER BY CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END DESC LIMIT 1";
$stmt = $conn->prepare($sql);

// получаем значение месяца из формы
$month = $_POST['month'];
$year = $_POST['month'];

// приводим значение к формату год-месяц
$month_month = date("m", strtotime($month));
$year_year = date("Y", strtotime($year));

// привязываем значение к параметру запроса
$stmt->bind_param("ss", $month_month, $year_year);

// выполняем запрос
$stmt->execute();

// получаем результат запроса в виде набора строк
$result = $stmt->get_result();
// выводим таблицу
echo "<table>";
echo "<tr><th>СНИЛС</th><th>ИМЯ</th><th>ТЕЛЕФОН</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row["snils"] . "</td><td>" . $row["patientname"] . "</td><td>" . $row["phone"] . "</td></tr>";
}
echo "</table>";

// закрываем подключение к базе данных
$stmt->close();
$conn->close();
?>