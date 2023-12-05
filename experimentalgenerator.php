<?php
require __DIR__ . "/vendor/autoload.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

use Dompdf\Dompdf;
use Dompdf\Options;
/**
 * Настройка модуля DomPDF. Настройка корневой папки.
 */
$options = new Options;
$options->setChroot(__DIR__);
$options->setIsRemoteEnabled(true);
$options->set('isJavascriptEnabled', TRUE);
$options = new Options();
$dompdf = new Dompdf($options);

/**
 * Бумага настроена на А4 в портретной ориентации
 */
$dompdf->setPaper("A4", "portrait");



$templateFile = 'templated.html';
$template = $_POST['template'];
echo $template;
file_put_contents($templateFile, $_POST['template']);
/*Открываем подключение к SQL. Подключаемся по адресу localhost с именем пользователя и паролем в заданную БД*/
$con_str=mysqli_connect('localhost', 'collector', 'connector', 'soprdb');
if (!$con_str) {
    error_log("Failed to connect to MySQL: " . mysqli_error($con_str));
    die('Internal server error');
}  
/* Берем со страницы формы запроса переменные по запросу. Придаем им нужное название для дальнейшего использования. */
$snils = mysqli_real_escape_string($con_str, $_REQUEST['snils']); 
/* Выбираем из БД данные, соответствующие по заданному параметру переменным, введенным ранее.
Названия переменных могут быть произвольными.  */
$result=mysqli_query($con_str, "SELECT *  FROM `soprdb`.`patientdb` WHERE snils= '$snils'");
/* Передаем данные из БД. Присваиваем им переменные. */  
$row = mysqli_fetch_array($result);
$id = $row['id'];
$clinicname = $row['clinicname'];
$diagnosis = $row['diagnosis'];
$icd10 = $row['icd10'];
$dateoffilling = $row['dateoffilling'];
$specialtyofdoctor = $row['specialtyofdoctor'];
$doctorname = $row['doctorname'];
$dateofdiagnosis = $row['dateofdiagnosis'];
$primarydiagnosis = $row['primarydiagnosis'];
$typeoffinding = $row['typeoffinding']; 
$startdispanser = $row['startdispanser'];
$stopdispanser = $row['stopdispanser'];
$stopreason = $row['stopreason'];
$patientname = $row['patientname'];
$sex = $row['sex'];
$dob = $row['dob'];
$regsubj = $row['regsubj'];
$regstate = $row['regstate'];
$city = $row['city'];
$county = $row['county'];
$street = $row['street'];
$house = $row['house'];
$flat = $row['flat'];
$phone = $row['phone'];
$lgota = $row['lgota'];
$appoint1 = $row['appoint1'];
$came1 = $row['came1'];
$appoint2 = $row['appoint2'];
$came2 = $row['came2'];
$appoint3 = $row['appoint3'];
$came3 = $row['came3'];
$appoint4 = $row['appoint4'];
$came4 = $row['came4'];
$appoint5 = $row['appoint5'];
$came5 = $row['came5'];
$appoint6 = $row['appoint6'];
$came6 = $row['came6'];
$appoint7 = $row['appoint7'];
$came7 = $row['came7'];
$appoint8 = $row['appoint8'];
$came8 = $row['came8'];
$appoint9 = $row['appoint9'];
$came9 = $row['came9'];
$appoint10 = $row['appoint10'];
$came10 = $row['came10'];
$appoint11 = $row['appoint11'];
$came11 = $row['came11'];
$appoint12 = $row['appoint12'];
$came12 = $row['came12'];
$appoint13 = $row['appoint13'];
$came13 = $row['came13'];
$appoint14 = $row['appoint14'];
$came14 = $row['came14'];
$diagchdate1 = $row['diagchdate1'];
$diagchform1 = $row['diagchform1'];
$diagchicd1 = $row['diagchicd1'];
$diagchdoctor1 = $row['diagchdoctor1'];
$diagchdate2 = $row['diagchdate2'];
$diagchform2 = $row['diagchform2'];
$diagchicd2 = $row['diagchicd2'];
$diagchdoctor2 = $row['diagchdoctor2'];
$diagchdate3 = $row['diagchdate3'];
$diagchform3 = $row['diagchform3'];
$diagchicd3 = $row['diagchicd3'];
$diagchdoctor3 = $row['diagchdoctor3'];
$complimentarydis = $row['complimentarydis'];
$event1 = $row['event1'];
$eventstart1 = $row['eventstart1'];
$eventdoc1 = $row['eventdoc1'];
$event2 = $row['event2'];
$eventstart2 = $row['eventstart2'];
$eventdoc2 = $row['eventdoc2'];
$event3 = $row['event3'];
$eventstart3 = $row['eventstart3'];
$eventdoc3 = $row['eventdoc3'];
$event4 = $row['event4'];
$eventstart4 = $row['eventstart4'];
$eventdoc4 = $row['eventdoc4'];
$event5 = $row['event5'];
$eventstart5 = $row['eventstart5'];
$eventdoc5 = $row['eventdoc5'];
$snils = $row['snils'];
// Считаем столбцы
$stmt = "SHOW COLUMNS FROM your_table_name LIKE 'event%'";
$result = $con_str->query($stmt);

$maxEventNumber = 0; // Переменная для хранения максимального числа из названия столбца

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        preg_match('/\d+/', $row["Field"], $matches);
        $eventNumber = (int) $matches[0];
        if ($eventNumber > $maxEventNumber) {
            $maxEventNumber = $eventNumber;
        }
    }
}

$numEvents = $maxEventNumber;
$numEventsJson = json_encode($numEvents);
/**Подставляем нужные данные в template.html */
$html = file_get_contents("templated.html");
$html = str_replace(["{{ clinicname }}", "{{ diagnosis }}", "{{ icd10 }}", "{{ dateoffilling }}", "{{ specialtyofdoctor }}", "{{ doctorname }}", "{{ dateofdiagnosis }}", "{{ primarydiagnosis }}", "{{ typeoffinding }}", "{{ startdispanser }}", "{{ stopdispanser }}", "{{ stopreason }}", "{{ patientname }}", "{{ sex }}", "{{ dob }}", "{{ regsubj }}", "{{ regstate }}", "{{ city }}", "{{ county }}", "{{ street }}", "{{ house }}", "{{ flat }}", "{{ phone }}", "{{ lgota }}", "{{ appoint1 }}", "{{ came1 }}", "{{ appoint2 }}", "{{ came2 }}", "{{ appoint3 }}", "{{ came3 }}", "{{ appoint4 }}", "{{ came4 }}", "{{ appoint5 }}", "{{ came5 }}", "{{ appoint6 }}", "{{ came6 }}", "{{ appoint7 }}", "{{ came7 }}", "{{ appoint8 }}", "{{ came8 }}", "{{ appoint9 }}", "{{ came9 }}", "{{ appoint10 }}", "{{ came10 }}", "{{ appoint11 }}", "{{ came11 }}", "{{ appoint12 }}", "{{ came12 }}", "{{ appoint13 }}", "{{ came13 }}", "{{ appoint14 }}", "{{ came14 }}", "{{ diagchdate1 }}", "{{ diagchform1 }}", "{{ diagchicd1 }}", "{{ diagchdoctor1 }}", "{{ diagchdate2 }}", "{{ diagchform2 }}", "{{ diagchicd2 }}", "{{ diagchdoctor2 }}", "{{ diagchdate3 }}", "{{ diagchform3 }}", "{{ diagchicd3 }}", "{{ diagchdoctor3 }}", "{{ complimentarydis }}", "{{ event1 }}", "{{ eventstart1 }}", "{{ eventdoc1 }}", "{{ event2 }}", "{{ eventstart2 }}", "{{ eventdoc2 }}", "{{ event3 }}", "{{ eventstart3 }}", "{{ eventdoc3 }}", "{{ event4 }}", "{{ eventstart4 }}", "{{ eventdoc4 }}", "{{ event5 }}", "{{ eventstart5 }}", "{{ eventdoc5 }}"], [$clinicname, $diagnosis, $icd10, $dateoffilling, $specialtyofdoctor, $doctorname, $dateofdiagnosis, $primarydiagnosis, $typeoffinding, $startdispanser, $stopdispanser, $stopreason, $patientname, $sex, $dob, $regsubj, $regstate, $city, $county, $street, $house, $flat, $phone, $lgota, $appoint1, $came1, $appoint2, $came2, $appoint3, $came3, $appoint4, $came4, $appoint5, $came5, $appoint6, $came6, $appoint7, $came7, $appoint8, $came8, $appoint9, $came9, $appoint10, $came10, $appoint11, $came11, $appoint12, $came12, $appoint13, $came13, $appoint14, $came14, $diagchdate1, $diagchform1, $diagchicd1, $diagchdoctor1, $diagchdate2, $diagchform2, $diagchicd2, $diagchdoctor2, $diagchdate3, $diagchform3, $diagchicd3, $diagchdoctor3, $complimentarydis, $event1, $eventstart1, $eventdoc1, $event2, $eventstart2, $eventdoc2, $event3, $eventstart3, $eventdoc3, $event4, $eventstart4, $eventdoc4, $event5, $eventstart5, $eventdoc5], $html);
$dompdf->loadHtml($html);


$dompdf->render();

$dompdf->addInfo("Title", "$patientname");

/**Отправка PDF в браузер для сохранения или печати. Имя соответствует ФИО пациента. */
$dompdf->stream("$patientname.pdf", ["Attachment" => 0]);

?>