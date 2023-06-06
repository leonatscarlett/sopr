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

// Проход по всем полям из запроса POST и добавление заполненных полей в запрос SQL
foreach ($_POST as $key => $value) {
    if (!empty($value) && $key != 'snilss') {
        $sql .= "$key='$value', ";
    }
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
