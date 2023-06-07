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

if (isset($_POST['stopdispanser']) && $_POST['stopdispanser'] !== '') {
    $stopdispanser = mysqli_real_escape_string($conn, $_POST['stopdispanser']);
    $sql .= "stopdispanser='" . $stopdispanser . "', ";
}

if (isset($_POST['stopreason']) && $_POST['stopreason'] !== '') {
    $stopreason = mysqli_real_escape_string($conn, $_POST['stopreason']);
    $sql .= "stopreason='" . $stopreason . "', ";
}

if (isset($_POST['appoint_field']) && $_POST['appoint_field'] !== '' && isset($_POST['dateappoint']) && $_POST['dateappoint'] !== '') {
    $appoint_field = mysqli_real_escape_string($conn, $_POST['appoint_field']);
    $dateappoint = mysqli_real_escape_string($conn, $_POST['dateappoint']);
    $sql .= $appoint_field . "='" . $dateappoint . "', ";
}

if (isset($_POST['came_field']) && $_POST['came_field'] !== '' && isset($_POST['datecame']) && $_POST['datecame'] !== '') {
    $came_field = mysqli_real_escape_string($conn, $_POST['came_field']);
    $datecame = mysqli_real_escape_string($conn, $_POST['datecame']);
    $sql .= $came_field . "='" . $datecame . "', ";
}

if (isset($_POST['diagchdate_field']) && $_POST['diagchdate_field'] !== '' && isset($_POST['diagchdate']) && $_POST['diagchdate'] !== '') {
    $diagchdate_field = mysqli_real_escape_string($conn, $_POST['diagchdate_field']);
    $diagchdate = mysqli_real_escape_string($conn, $_POST['diagchdate']);
    $sql .= $diagchdate_field . "='" . $diagchdate . "', ";
}

if (isset($_POST['diagchform_field']) && $_POST['diagchform_field'] !== '' && isset($_POST['diagchform']) && $_POST['diagchform'] !== '') {
    $diagchform_field = mysqli_real_escape_string($conn, $_POST['diagchform_field']);
    $diagchform = mysqli_real_escape_string($conn, $_POST['diagchform']);
    $sql .= $diagchform_field . "='" . $diagchform . "', ";
}

if (isset($_POST['diagchicd_field']) && $_POST['diagchicd_field'] !== '' && isset($_POST['diagchicd']) && $_POST['diagchicd'] !== '') {
    $diagchicd_field = mysqli_real_escape_string($conn, $_POST['diagchicd_field']);
    $diagchicd = mysqli_real_escape_string($conn, $_POST['diagchicd']);
    $sql .= $diagchicd_field . "='" . $diagchicd . "', ";
}

if (isset($_POST['diagchdoctor_field']) && $_POST['diagchdoctor_field'] !== '' && isset($_POST['diagchdoctor']) && $_POST['diagchdoctor'] !== '') {
    $diagchdoctor_field = mysqli_real_escape_string($conn, $_POST['diagchdoctor_field']);
    $diagchdoctor = mysqli_real_escape_string($conn, $_POST['diagchdoctor']);
    $sql .= $diagchdoctor_field . "='" . $diagchdoctor . "', ";
}

if (isset($_POST['event_field']) && $_POST['event_field'] !== '' && isset($_POST['event']) && $_POST['event'] !== '') {
    $event_field = mysqli_real_escape_string($conn, $_POST['event_field']);
    $event = mysqli_real_escape_string($conn, $_POST['event']);
    $sql .= $event_field . "='" . $event . "', ";
}

if (isset($_POST['eventstart_field']) && $_POST['eventstart_field'] !== '' && isset($_POST['eventstart']) && $_POST['eventstart'] !== '') {
    $eventstart_field = mysqli_real_escape_string($conn, $_POST['eventstart_field']);
    $eventstart = mysqli_real_escape_string($conn, $_POST['eventstart']);
    $sql .= $eventstart_field . "='" . $eventstart . "', ";
}

if (isset($_POST['eventstop_field']) && $_POST['eventstop_field'] !== '' && isset($_POST['eventstop']) && $_POST['eventstop'] !== '') {
    $eventstop_field = mysqli_real_escape_string($conn, $_POST['eventstop_field']);
    $eventstop = mysqli_real_escape_string($conn, $_POST['eventstop']);
    $sql .= $eventstop_field . "='" . $eventstop . "', ";
}

if (isset($_POST['finmark_field']) && $_POST['finmark_field'] !== '' && isset($_POST['finmark']) && $_POST['finmark'] !== '') {
    $finmark_field = mysqli_real_escape_string($conn, $_POST['finmark_field']);
    $finmark = mysqli_real_escape_string($conn, $_POST['finmark']);
    $sql .= $finmark_field . "='" . $finmark . "', ";
}

if (isset($_POST['eventdoc_field']) && $_POST['eventdoc_field'] !== '' && isset($_POST['eventdoc']) && $_POST['eventdoc'] !== '') {
    $eventdoc_field = mysqli_real_escape_string($conn, $_POST['eventdoc_field']);
    $eventdoc = mysqli_real_escape_string($conn, $_POST['eventdoc']);
    $sql .= $eventdoc_field . "='" . $eventdoc . "', ";
}


// Удаление лишней запятой и пробела в конце строки запроса
$sql = rtrim($sql, ', ');

// Добавление условия в запрос SQL
$sql .= " WHERE snils='$snilss'";

// Выполнение запроса
if (mysqli_query($conn, $sql)) {
    echo "Данные успешно обновлены";
} else {
    echo "Ошибка обновления данных: " . mysqli_error($conn);
}
// Закрытие подключения к базе данных
mysqli_close($conn);
?>
