<?php
// Подключение к базе данных

$conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

// Проверка подключения к базе данных
if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Получение значения уникального ID и новой строки из запроса POST
$snilss = $_POST['snilss'];
//$stopdispanser = $_POST['stopdispanser'];
//$stopreason = $_POST['stopreason'];
$appoint_field = $_POST['appoint_field'];
$dateappoint = $_POST['dateappoint'];
$came_field = $_POST['came_field'];
$datecame = $_POST['datecame'];
//$diagchdate1 = $_POST['diagchdate1'];
//$diagchform1 = $_POST['diagchform1'];
//$diagchicd1 = $_POST['diagchicd1'];
/*$diagchdoctor1 = $_POST['diagchdoctor1'];
$diagchdate2 = $_POST['diagchdate2'];
$diagchform2 = $_POST['diagchform2'];
$diagchicd2 = $_POST['diagchicd2'];
$diagchdoctor2 = $_POST['diagchdoctor2'];
$diagchdate3 = $_POST['diagchdate3'];
$diagchform3 = $_POST['diagchform3'];
$diagchicd3 = $_POST['diagchicd3'];
$diagchdoctor3 = $_POST['diagchdoctor3'];
$event1 = $_POST['event1'];
$event1start = $_POST['event1start'];
$event1stop = $_POST['event1stop'];
$finmark1 = $_POST['finmark1'];
$eventdoc1 = $_POST['eventdoc1'];
$event2 = $_POST['event2'];
$event2start = $_POST['event2start'];
$event2stop = $_POST['event2stop'];
$finmark2 = $_POST['finmark2'];
$eventdoc2 = $_POST['eventdoc2'];
$event3 = $_POST['event3'];
$event3start = $_POST['event3start'];
$event3stop = $_POST['event3stop'];
$finmark3 = $_POST['finmark3'];
$eventdoc3 = $_POST['eventdoc3']; */


$sql = "UPDATE patientdb SET $appoint_field = '$dateappoint', $came_field = '$datecame' WHERE snils=$snilss";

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
