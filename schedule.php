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
if (!empty('appoint1')){
// задаем запрос на выборку данных
$sql = "SELECT * FROM patientdb WHERE MONTH(appoint1) = ? and YEAR(appoint1) = ?";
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
}
if(!empty('appoint2')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint2) = ? and YEAR(appoint2) = ?";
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
}
if(!empty('appoint3')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint3) = ? and YEAR(appoint3) = ?";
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
}
if(!empty('appoint4')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint4) = ? and YEAR(appoint4) = ?";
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
}
if(!empty('appoint5')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint5) = ? and YEAR(appoint5) = ?";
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
}
if(!empty('appoint6')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint6) = ? and YEAR(appoint6) = ?";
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
}
if(!empty('appoint7')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint7) = ? and YEAR(appoint7) = ?";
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
}
if(!empty('appoint8')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint8) = ? and YEAR(appoint8) = ?";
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
}
if(!empty('appoint9')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint9) = ? and YEAR(appoint9) = ?";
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
}
if(!empty('appoint10')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint10) = ? and YEAR(appoint10) = ?";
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
}
if(!empty('appoint11')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint11) = ? and YEAR(appoint11) = ?";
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
}
if(!empty('appoint12')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint12) = ? and YEAR(appoint12) = ?";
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
}
if(!empty('appoint13')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint13) = ? and YEAR(appoint13) = ?";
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
}
if(!empty('appoint14')) {
    // задаем запрос на выборку данных
    $sql = "SELECT * FROM patientdb WHERE MONTH(appoint14) = ? and YEAR(appoint14) = ?";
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
}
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