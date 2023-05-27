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
$clinicname = mysqli_real_escape_string($link, $_REQUEST['clinicname']);
$diagnosis = mysqli_real_escape_string($link, $_REQUEST['diagnosis']);
$icd10 = mysqli_real_escape_string($link, $_REQUEST['icd10']);
$dateoffilling = mysqli_real_escape_string($link, $_REQUEST['dateoffilling']);
$specialtyofdoctor = mysqli_real_escape_string($link, $_REQUEST['specialtyofdoctor']);
$doctorname = mysqli_real_escape_string($link, $_REQUEST['doctorname']);
$dateofdiagnosis = mysqli_real_escape_string($link, $_REQUEST['dateofdiagnosis']);
$primarydiagnosis = mysqli_real_escape_string($link, $_REQUEST['primarydiagnosis']);
$typeoffinding = mysqli_real_escape_string($link, $_REQUEST['typeoffinding']); 
$startdispanser = mysqli_real_escape_string($link, $_REQUEST['startdispanser']);
$stopdispanser = mysqli_real_escape_string($link, $_REQUEST['stopdispanser']);
$stopreason = mysqli_real_escape_string($link, $_REQUEST['stopreason']);
$patientname = mysqli_real_escape_string($link, $_REQUEST['patientname']);
$sex = mysqli_real_escape_string($link, $_REQUEST['sex']);
$dob = mysqli_real_escape_string($link, $_REQUEST['dob']);
$regsubj = mysqli_real_escape_string($link, $_REQUEST['regsubj']);
$regstate = mysqli_real_escape_string($link, $_REQUEST['regstate']);
$city = mysqli_real_escape_string($link, $_REQUEST['city']);
$county = mysqli_real_escape_string($link, $_REQUEST['county']);
$street = mysqli_real_escape_string($link, $_REQUEST['street']);
$house = mysqli_real_escape_string($link, $_REQUEST['house']);
$flat = mysqli_real_escape_string($link, $_REQUEST['flat']);
$phone = mysqli_real_escape_string($link, $_REQUEST['phone']);
$lgota = mysqli_real_escape_string($link, $_REQUEST['lgota']);
$appoint1 = mysqli_real_escape_string($link, $_REQUEST['appoint1']);
$came1 = mysqli_real_escape_string($link, $_REQUEST['came1']);
$diagchdate1 = mysqli_real_escape_string($link, $_REQUEST['diagchdate1']);
$diagchform1 = mysqli_real_escape_string($link, $_REQUEST['diagchform1']);
$diagchicd1 = mysqli_real_escape_string($link, $_REQUEST['diagchicd1']);
$diagchdoctor1 = mysqli_real_escape_string($link, $_REQUEST['diagchdoctor1']);
$complimentarydis = mysqli_real_escape_string($link, $_REQUEST['complimentarydis']);
$event1 = mysqli_real_escape_string($link, $_REQUEST['event1']);
$event1start = mysqli_real_escape_string($link, $_REQUEST['event1start']);
$event1stop = mysqli_real_escape_string($link, $_REQUEST['event1stop']);
$finmark1 = mysqli_real_escape_string($link, $_REQUEST['finmark1']);
$eventdoc1 = mysqli_real_escape_string($link, $_REQUEST['eventdoc1']);
$snils = mysqli_real_escape_string($link, $_REQUEST['snils']);
/* Попытка выполнения запроса вставки.
Вставка выполняется в определенную таблицу БД, перечисляем переменные из прошлых запросов */
$sql = "INSERT INTO patientdb (clinicname, diagnosis, icd10, dateoffilling, specialtyofdoctor, doctorname, dateofdiagnosis, primarydiagnosis, typeoffinding, startdispanser, stopdispanser, stopreason, patientname, sex, dob, regsubj, regstate, city, county, street, house, flat, phone, lgota, appoint1, came1, diagchdate1, diagchform1, diagchicd1, diagchdoctor1, complimentarydis, event1, event1start, event1stop, finmark1, eventdoc1, snils) VALUES ('$clinicname', '$diagnosis', '$icd10', '$dateoffilling', '$specialtyofdoctor', '$doctorname', '$dateofdiagnosis', '$primarydiagnosis', '$typeoffinding', '$startdispanser', '$stopdispanser', '$stopreason', '$patientname', '$sex', '$dob', '$regsubj', '$regstate', '$city', '$county', '$street', '$house', '$flat', '$phone', '$lgota', '$appoint1', '$came1', '$diagchdate1', '$diagchform1', '$diagchicd1', '$diagchdoctor1', '$complimentarydis', '$event1', '$event1start', '$event1stop', '$finmark1', '$eventdoc1', '$snils')";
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