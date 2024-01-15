<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="X-UA-Compatible" content="text/html; charset=utf-8">
<meta content="width=device-width, initial-scale=1.0">
<title>Данные пациентов</title>
<link href="bootstrap.min.css" rel="stylesheet">
</head>
<body style="margin: 50px;">
<script>
</script>
    <h1>Перечень пациентов</h1>
    <br>
    <table table class="table table-hover">
        <thead>
            <tr>
                <th>ФИО пациента</th>
                <th>Дата рождения</th>
                <th>Дата начала диспансерного наблюдения</th>
                <th>Диагноз</th>
                <th>Дата явки</th>
            </tr>
        </thead>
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
// приводим значение к формату год-месяц-день и затем к формату год-месяц
$month_month = date("m", strtotime(date("Y-m-d", strtotime($month))));
$year_year = date("Y", strtotime($year));
// создаем массив значений для bind_param()
$params = array();
for ($i = 0; $i < 28; $i+=2) {
    // добавляем пары значений месяца и года для каждого из 14 полей appointN
    $params[] = $month_month;
    $params[] = $year_year;
}
// привязываем значения к параметрам запроса
$types = str_repeat('s', count($params));
$stmt->bind_param($types, ...$params);
// выполняем запрос
$stmt->execute();
// получаем результат запроса в виде набора строк
$result = $stmt->get_result();
// создаем массив со значениями из поля appointN, соответствующими заданным месяцу и году
$appoints = array();
while ($row = $result->fetch_assoc()) {
    for($n = 1; $n <= 14; $n++) {
        $appoint_month = date("m", strtotime($row["appoint$n"] ?? ''));
        $appoint_year = date("Y", strtotime($row["appoint$n"] ?? ''));
        if($appoint_month == $month_month && $appoint_year == $year_year && $row["appoint$n"] != "") {
            $appoints[] = $row["appoint$n"];
        }
    }
}
// начинаем буфер вывода
ob_start();

// отображаем таблицу, если $appoints не пустой
if (!empty($appoints)) {
    echo "<table>
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Дата рождения</th>
                    <th>Начало диспансерного наблюдения</th>
                    <th>Диагноз</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>";

    foreach ($appoints as $appoint) {
        // объявляем подготовленный запрос
        $stmt = $conn->prepare("SELECT * FROM patientdb WHERE appoint1=? OR appoint2=? OR appoint3=? OR appoint4=? OR appoint5=? OR appoint6=? OR appoint7=? OR appoint8=? OR appoint9=? OR appoint10=? OR appoint11=? OR appoint12=? OR appoint13=? OR appoint14=?");

        // связываем значения параметров запроса с помощью bind_param
        $stmt->bind_param(
            "ssssssssssssss",
            $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint, $appoint
        );

        // выполняем запрос
        $stmt->execute();

        // получаем результат запроса
        $result = $stmt->get_result();

        // проверяем наличие строк и выводим их
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $patientname = $row['patientname'];
                $dob = $row['dob'];
                $startdispanser = $row['startdispanser'];
                $diagnosis = $row['diagnosis'];
                echo "<tr>
                        <td>$patientname</td>
                        <td>$dob</td>
                        <td>$startdispanser</td>
                        <td>$diagnosis</td>
                        <td>$appoint</td>
                    </tr>";
            }
        }
        $result->free_result(); // освобождаем результат запроса
        unset($appoints); // очищаем массив $appoints
        $stmt->close(); // закрываем подготовленный запрос
    }

    echo "</tbody></table>";
} else {
    // выводим сообщение, если $appoints пустой
    echo "Не найдено записей для выбранного месяца и года.";
}

// очищаем буфер вывода и выводим содержимое на экран
ob_end_flush();

?>