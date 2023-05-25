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
                <th>Дата первичного обращения</th>
                <th>Диагноз</th>
                <th>День явки</th>
                <th>Месяц явки</th>
                <th>Год явки</th>
                <th>Диагноз</th>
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
$doctorr = mysqli_real_escape_string($con_str, $_REQUEST['doctorr']);
/* Выбираем из БД данные, соответствующие по заданному параметру переменным, введенным ранее.
В нашем случае yoa - месяц приема в БД сравнивается с yoar - месяцем приема, запрошенным из селектора HTML-формы. То же с doctor и doctorr.
Названия переменных могут быть произвольными.  */
$result=mysqli_query($con_str, "SELECT *  FROM `soprdb`.`patientdb` WHERE moa= '$moar' AND yoa= '$yoar' AND doctor= '$doctorr' ORDER BY `moa`");
/* Передаем на страницу данные из БД. Присваиваем им переменные. */  
while($row = mysqli_fetch_array($result)){
    $patientname=$row['patientname'];
    $dob=$row['dob'];
    $primaryappointment=$row['primaryappointment'];
   $diagnosis=$row['diagnosis'];
    $doa=$row['doa'];
    $moa=$row['moa'];
    $yoa=$row['yoa'];
    $doctor=$row['doctor'];
 /* Выводим присвоенные данные из БД на страницу. */
 if (!$result) {
  echo "ERROR: Не удалось выполнить $result. " . mysqli_error($result);
 } else{
    echo "<p>
        <tbody>
            <tr>
                <td>$patientname</td>
                <td>$dob</td>
                <td>$primaryappointment</td>
                <td>$diagnosis</td>
                <td>$doa</td>
                <td>$moa</td>
                <td>$yoa</td>
                <td>$doctor</td>
            </tr>
        </tbody>
</p>";
    }
  }
 mysqli_close($con_str);
?>
</table>
<a class="btn btn-outline-dark" href=show.html role="button">Вернуться</button>
<script src="bootstrap.bundle.min.js"></script>
</body>
