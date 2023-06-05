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

$sql = "UPDATE patientdb SET $appoint_field = '$dateappoint', $came_field = '$datecame', $diagchdate_field = '$diagchdate', $diagchform_field = '$diagchform', $diagchicd_field = '$diagchicd', $diagchdoctor_field = '$diagchdoctor', $event_field = '$event', $eventstart_field = '$eventstart', $eventstop_field = '$eventstop', $finmark_field = '$finmark', $eventdoc_field = '$eventdoc', stopdispanser = 'stopdispanser', stopreason = 'stopreason' WHERE snils=$snilss";

/* $fields = ['stopdispanser', 'stopreason', 'diagchdate1', 'diagchform1', 'diagchicd1', 'diagchdoctor1', 'diagchdate2', 'diagchform2', 'diagchicd2', 'diagchdoctor2', 'diagchdate3', 'diagchform3', 'diagchicd3', 'diagchdoctor3', 'event1', 'event1start', 'event1stop', 'finmark1', 'eventdoc1', 'event2', 'event2start', 'event2stop', 'finmark2', 'eventdoc2', 'event3', 'event3start', 'event3stop', 'finmark3', 'eventdoc3'];
$values = [];

foreach ($fields as $field) {
    if (isset($_POST[$field])) {
        $value = $_POST[$field];
        if (!empty($value)) {
            $values[] = "$field='$value'";
        }
    }
}

if (!empty($values)) {
    $sql .= implode(", ", $values);
    $sql .= " WHERE snils=$snilss";
    */
    // Выполнение запроса
    if (mysqli_query($conn, $sql)) {
        echo "Данные успешно обновлены";
    } else {
        echo "Ошибка обновления данных: " . mysqli_error($conn);
    }
/*} else {
    echo "Нет данных для обновления";
} */

// Закрытие подключения к базе данных
mysqli_close($conn);
?>
