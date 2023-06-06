<?php
// Подключение к базе данных

$conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

// Проверка подключения к базе данных
if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Получение значения уникального ID и новой строки из запроса POST
$snilss = $_POST['snilss'];
$stopdispanser = $_POST['stopdispanser'];
$stopreason = $_POST['stopreason'];
$appoint_field = $_POST['appoint_field'];
$dateappoint = $_POST['dateappoint'];
$came_field = $_POST['came_field'];
$datecame = $_POST['datecame'];
$diagchdate_field = $_POST['diagchdate_field'];
$diagchdate = $_POST['diagchdate'];
$diagchform_field = $_POST['diagchform_field'];
$diagchform = $_POST['diagchform'];
$diagchicd_field = $_POST['diagchicd_field'];
$diagchicd = $_POST['diagchicd'];
$diagchdoctor_field = $_POST['diagchdoctor_field'];
$diagchdoctor = $_POST['diagchdoctor'];
$event_field = $_POST['event_field'];
$event = $_POST['event'];
$eventstart_field = $_POST['eventstart_field'];
$eventstart = $_POST['eventstart'];
$eventstop_field = $_POST['eventstop_field'];
$eventstop = $_POST['eventstop'];
$finmark_field = $_POST['finmark_field'];
$finmark = $_POST['finmark'];
$eventdoc_field = $_POST['eventdoc_field'];
$eventdoc = $_POST['eventdoc'];

// Создание пустой строки для запроса SQL
$sql = "UPDATE patientdb SET ";

// Проверка заполненности поля stopdispanser
if (isset($_POST['stopdispanser'])) {
    $stopdispanser = $_POST['stopdispanser'];
    $sql .= "stopdispanser='$stopdispanser', ";
}

// Проверка заполненности поля stopreason
if (isset($_POST['stopreason'])) {
    $stopreason = $_POST['stopreason'];
    $sql .= "stopreason='$stopreason', ";
}

// Проверка заполненности поля dateappoint
if (isset($_POST['dateappoint'])) {
    $appoint_field = $_POST['appoint_field'];
    $dateappoint = $_POST['dateappoint'];
    $sql .= "$appoint_field='$dateappoint', ";
}

// Проверка заполненности поля datecame
if (isset($_POST['datecame'])) {
    $came_field = $_POST['came_field'];
    $datecame = $_POST['datecame'];
    $sql .= "$came_field='$datecame', ";
}

// Проверка заполненности поля diagchdate
if (isset($_POST['diagchdate'])) {
    $diagchdate_field = $_POST['diagchdate_field'];
    $diagchdate = $_POST['diagchdate'];
    $sql .= "$diagchdate_field='$diagchdate', ";
}

// Проверка заполненности поля diagchform
if (isset($_POST['diagchform'])) {
    $diagchform_field = $_POST['diagchform_field'];
    $diagchform = $_POST['diagchform'];
    $sql .= "$diagchform_field='$diagchform', ";
}

// Проверка заполненности поля diagchicd
if (isset($_POST['diagchicd'])) {
    $diagchicd_field = $_POST['diagchicd_field'];
    $diagchicd = $_POST['diagchicd'];
    $sql .= "$diagchicd_field='$diagchicd', ";
}

// Проверка заполненности поля diagchdoctor
if (isset($_POST['diagchdoctor'])) {
    $diagchdoctor_field = $_POST['diagchdoctor_field'];
    $diagchdoctor = $_POST['diagchdoctor'];
    $sql .= "$diagchdoctor_field='$diagchdoctor', ";
}

// Проверка заполненности поля event
if (isset($_POST['event'])) {
    $event_field = $_POST['event_field'];
    $event = $_POST['event'];
    $sql .= "$event_field='$event', ";
}

// Проверка заполненности поля eventstart
if (isset($_POST['eventstart'])) {
    $eventstart_field = $_POST['eventstart_field'];
    $eventstart = $_POST['eventstart'];
    $sql .= "$eventstart_field='$eventstart', ";
}

// Проверка заполненности поля eventstop
if (isset($_POST['eventstop'])) {
    $eventstop_field = $_POST['eventstop_field'];
    $eventstop = $_POST['eventstop'];
    $sql .= "$eventstop_field='$eventstop', ";
}

// Проверка заполненности поля finmark
if (isset($_POST['finmark'])) {
    $finmark_field = $_POST['finmark_field'];
    $finmark = $_POST['finmark'];
    $sql .= "$finmark_field='$finmark', ";
}

// Проверка заполненности поля eventdoc
if (isset($_POST['eventdoc'])) {
    $eventdoc_field = $_POST['eventdoc_field'];
    $eventdoc = $_POST['eventdoc'];
    $sql .= "$eventdoc_field='$eventdoc', ";
}

// Удаление лишней запятой и пробела в конце строки запроса
$sql = rtrim($sql, ', ');

// Добавление условия в запрос SQL
$sql .= " WHERE snils=$snilss";

// Выполнение запроса
if (mysqli_query($conn, $sql)) {
    echo "Данные успешно обновлены";
} else {
    echo "Ошибка обновления данных: " . mysqli_error($conn);
}
// Закрытие подключения к базе данных
mysqli_close($conn);
?>
