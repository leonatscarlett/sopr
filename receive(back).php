<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="X-UA-Compatible" content="text/html; charset=utf-8">
<meta content="width=device-width, initial-scale=1.0">
<title>Данные пациентов</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
</head>
<body style="margin: 50px;">
<script>

</script>
    <h1>Перечень пациентов</h1>
    <br>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Отчество</th>
                <th>Дата рождения</th>
                <th>Диагноз</th>
                <th>День явки</th>
                <th>Месяц явки</th>
                <th>Год явки</th>
            </tr>
        </thead>
<?php
/*Открываем подключение к SQL. Подключаемся по адресу localhost с именем пользователя и паролем в заданную БД*/
$con_str=mysqli_connect('localhost', 'collector', 'connector', 'soprdb');
if (!$con_str) {
    error_log("Failed to connect to MySQL: " . mysqli_error($con_str));
    die('Internal server error');
}  
/* Берем со страницы формы запроса переменные по запросу. Придаем им нужное название для дальнейшего использования. */
$moar = mysqli_real_escape_string($con_str, $_REQUEST['moar']); 
$yoar = mysqli_real_escape_string($con_str, $_REQUEST['yoar']);
/* Выбираем из БД данные, соответствующие по заданному параметру переменным, введенным ранее.
В нашем случае moa - месяц приема в БД сравнивается с moar - месяцем приема, запрошенным из селектора HTML-формы. То же с yoa и yoar.
Названия переменных могут быть произвольными.  */
$result=mysqli_query($con_str, "SELECT *  FROM `soprdb`.`patientdb` WHERE moa= '$moar' AND yoa= '$yoar'");
/* Передаем на страницу данные из БД. Присваиваем им переменные. */  
while($row = mysqli_fetch_array($result)){
    $firstname=$row['firstname'];
    $lastname=$row['lastname'];
    $surname=$row['surname'];
   $dob=$row['dob'];
    $diagnosis=$row['diagnosis'];
    $doa=$row['doa'];
    $moa=$row['moa'];
    $yoa=$row['yoa'];
 /* Выводим присвоенные данные из БД на страницу. */
 if (!$result) {
  echo "ERROR: Не удалось выполнить $result. " . mysqli_error($result);
 } else{
    echo "<p>
        <tbody>
            <tr>
                <td>$lastname</td>
                <td>$firstname</td>
                <td>$surname</td>
                <td>$dob</td>
                <td>$diagnosis</td>
                <td>$doa</td>
                <td>$moa</td>
                <td>$yoa</td>
            </tr>
        </tbody>
</p>";
    }
  }
 mysqli_close($con_str);
?>
</table>
</body>
