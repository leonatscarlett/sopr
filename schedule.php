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
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ФИО пациента</th>
                <th>Дата рождения</th>
                <th>Дата начала диспансерного наблюдения</th>
                <th>СНИЛС</th>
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
<<<<<<< HEAD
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
=======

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
>>>>>>> adf474c2465ad69741957e1e05eb659af408e688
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

<<<<<<< HEAD
// выводим таблицу
echo "<table>";
echo "<tr><th>СНИЛС</th><th>ИМЯ</th><th>ТЕЛЕФОН</th></tr>";
=======
// создаем массив со значениями из поля appointN, соответствующими заданным месяцу и году
$appoints = array();
>>>>>>> adf474c2465ad69741957e1e05eb659af408e688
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

    
    // выводим строку таблицы для каждого значения в $appoints
    foreach ($appoints as $appoint) {
        $result = $conn->query("SELECT * FROM patientdb WHERE appoint1='$appoint' OR appoint2='$appoint' OR appoint3='$appoint' OR appoint4='$appoint' OR appoint5='$appoint' OR appoint6='$appoint' OR appoint7='$appoint' OR appoint8='$appoint' OR appoint9='$appoint' OR appoint10='$appoint' OR appoint11='$appoint' OR appoint12='$appoint' OR appoint13='$appoint' OR appoint14='$appoint'");
        $row = $result->fetch_assoc();
        $patientname=$row['patientname'];
        $dob=$row['dob'];
        $startdispanser=$row['startdispanser'];
        $diagnosis=$row['diagnosis'];
        $snils=$row['snils'];

        // выводим строку таблицы
        echo "<tr>
                <td>$patientname</td>
                <td>$dob</td>
                <td>$startdispanser</td>
                <td>$snils</td>
                <td>$diagnosis</td>
                <td>$appoint</td>
             </tr>";
    }
    echo "</tbody></table>";
} else {
    // выводим сообщение, если $appoints пустой
    echo "Не найдено записей для выбранного месяца и года.";
}

// очищаем буфер вывода и выводим содержимое на экран
ob_end_flush();


// закрываем подключение к базе данных
$stmt->close();
$conn->close();
?>