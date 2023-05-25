<?php
require __DIR__ . "/vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;
/**
 * Set the Dompdf options
 */
$options = new Options;
$options->setChroot(__DIR__);
$options->setIsRemoteEnabled(true);

$options = new Options();
$dompdf = new Dompdf($options);

/**
 * Set the paper size and orientation
 */
$dompdf->setPaper("A4", "portrait");

/**
 * Load the HTML and replace placeholders with values from the form
 */


/* $html = str_replace(["{{ name }}", "{{ quantity }}"], [$name, $quantity], $html); */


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
$result=mysqli_query($con_str, "SELECT *  FROM `soprdb`.`patientdb` WHERE moa= '$moar' AND yoa= '$yoar' AND doctor= '$doctorr'");
/* Передаем на страницу данные из БД. Присваиваем им переменные. */  
$row = mysqli_fetch_array($result);
    $patientname=$row['patientname'];
    $dob=$row['dob'];
    $primaryappointment=$row['primaryappointment'];
   $diagnosis=$row['diagnosis'];
    $doa=$row['doa'];
    $moa=$row['moa'];
    $yoa=$row['yoa'];
    $doctor=$row['doctor'];
$html = file_get_contents("template.html");
$html = str_replace(["{{ patientname }}", "{{ dob }}"], [$patientname, $dob], $html);
$dompdf->loadHtml($html);


$dompdf->render();

$dompdf->addInfo("Title", "An Example PDF"); // "add_info" in earlier versions of Dompdf

/**Send the PDF to the browser */
$dompdf->stream("$patientname.pdf", ["Attachment" => 0]);

/**
 * Save the PDF file locally
 */
$output = $dompdf->output();
file_put_contents("file.pdf", $output);
?>