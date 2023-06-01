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
$sql = "SELECT * FROM patientdb WHERE ";
$conditions = array();
for ($i = 1; $i <= 14; $i++) {
    // добавляем условие по каждому из 14 полей appointN
    $month_year = "MONTH(appoint$i) = ? AND YEAR(appoint$i) = ?";
    $conditions[] = $month_year;
}
// объединяем все условия в один запрос
$sql .= implode(" OR ", $conditions);
$stmt = $conn->prepare($sql);

// получаем значение месяца из формы
$month = $_POST['month'];
$year = $_POST['month'];

// приводим значение к формату год-месяц
$month_month = date("m", strtotime($month));
$year_year = date("Y", strtotime($year));

// создаем массив значений для bind_param()
$params = array();
for ($i = 0; $i < 28; $i+=2) {
    // добавляем пары значений месяца и года для каждого из 14 полей appointN
    $params[] = $month_month;
    $params[] = $year_year;
}
// привязываем значения к параметрам запроса
$stmt->bind_param(str_repeat("ss", 14), ...$params);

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