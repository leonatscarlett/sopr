<?php
// Попытка подключения к серверу MySQL. Синтаксис: хост (localhost в случае локальной машины), имя пользователя SQL, пароль SQL, название БД
$link = mysqli_connect("localhost", "collector", "connector", "soprdb");
 
// Проверьте подключение
if($link === false){
    die("ERROR: Нет подключения. " . mysqli_connect_error());
}
 
/* mysqli_real_escape_string экранирует специальные символы в строке. 
Выполняем реквест со страницы формы - переменные можно называть так как требуется. 
$название_в_БД = mysqli_real_escape_string($link, $_REQUEST['название_переменной_в_форме']); */
$patientname = mysqli_real_escape_string($link, $_REQUEST['patientname']);
$dob = mysqli_real_escape_string($link, $_REQUEST['dob']);
$primaryappointment = mysqli_real_escape_string($link, $_REQUEST['primaryappointment']);
$diagnosis = mysqli_real_escape_string($link, $_REQUEST['diagnosis']);
$doa = mysqli_real_escape_string($link, $_REQUEST['doa']);
$moa = mysqli_real_escape_string($link, $_REQUEST['moa']);
$yoa = mysqli_real_escape_string($link, $_REQUEST['yoa']);
$doctor = mysqli_real_escape_string($link, $_REQUEST['doctor']);
 
/* Попытка выполнения запроса вставки.
Вставка выполняется в определенную таблицу БД, перечисляем переменные из прошлых запросов */
$sql = "INSERT INTO patientdb (patientname, dob, primaryappointment, diagnosis, doa, moa, yoa, doctor) VALUES ('$patientname', '$dob', '$primaryappointment', '$diagnosis', '$doa', '$moa', '$yoa', '$doctor')";
/*Простой JS скрипт для возвращения на исходную страницу после введения данных. Выдает окно об успешности введения данных. */
if(mysqli_query($link, $sql)){
    echo "<script LANGUAGE='JavaScript'>
    window.alert('Данные успешно введены!');
    window.location.href='index.html';
    </script>";

} else{
    echo "ERROR: Не удалось выполнить $sql. " . mysqli_error($link);
}
 
// Закрыть соединение
mysqli_close($link);
?>