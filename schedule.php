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
$sql = "SELECT * FROM patientdb WHERE 
(MONTH(appoint1) = ? and YEAR(appoint1) = ?) OR 
(MONTH(appoint2) = ? and YEAR(appoint2) = ?) OR 
(MONTH(appoint3) = ? and YEAR(appoint3) = ?) or
(MONTH(appoint4) = ? and YEAR(appoint4) = ?) or
(MONTH(appoint5) = ? and YEAR(appoint5) = ?) or
(MONTH(appoint6) = ? and YEAR(appoint6) = ?) or
(MONTH(appoint7) = ? and YEAR(appoint7) = ?)or
(MONTH(appoint8) = ? and YEAR(appoint8) = ?) or
(MONTH(appoint9) = ? and YEAR(appoint9) = ?) or
(MONTH(appoint10) = ? and YEAR(appoint10) = ?) or
(MONTH(appoint11) = ? and YEAR(appoint11) = ?) or
(MONTH(appoint12) = ? and YEAR(appoint12) = ?) or
(MONTH(appoint13) = ? and YEAR(appoint13) = ?) or
(MONTH(appoint14) = ? and YEAR(appoint14) = ?)";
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