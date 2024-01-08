    <?php

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', 'error.log');
    require __DIR__ . "/vendor/autoload.php";use Dompdf\Dompdf;
    use Dompdf\Options;
    /**
     * Настройка модуля DomPDF. Настройка корневой папки.
     */
    $options = new Options;
    $options->setChroot(__DIR__);
    $options->setIsRemoteEnabled(true);
    $dompdf = new Dompdf($options);

    /**
     * Бумага настроена на А4 в портретной ориентации
     */
    $dompdf->setPaper("A4", "portrait");
    $templateFile = 'templating.html';
    $template = $_POST['template'];
    $snils = $_POST['snils'];
    file_put_contents($templateFile, $_POST['template']);

    /*Открываем подключение к SQL. Подключаемся по адресу localhost с именем пользователя и паролем в заданную БД*/
    $con_str=mysqli_connect('localhost', 'collector', 'connector', 'soprdb');
    /* Выбираем из БД данные, соответствующие по заданному параметру переменным, введенным ранее.
    Названия переменных могут быть произвольными.  */
    $result=mysqli_query($con_str, "SELECT *  FROM `soprdb`.`patientdb` WHERE snils= '$snils'");
    /* Передаем данные из БД. Присваиваем им переменные. */  
    $row = mysqli_fetch_array($result);
    $identifier = $row['identifier'];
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
    $snils = $row['snils'];
        $maxN = 0;

        $i = 1;
        while (true) {
            if (isset($row['event' . $i])) {
                $event = $row['event' . $i];
                $eventstart = $row['eventstart' . $i];
                $eventdoc = $row['eventdoc' . $i];
        
                if (!empty($event) && !empty($eventstart) && !empty($eventdoc)) {
                    $maxN = $i;
                    $i++;
                } else {
                    break;
                }
            } else {
                break;
            }
        }

    $replacements = array(
        '{{ didi }}' => $identifier,
        '{{ clinicname }}' => $clinicname,
        '{{ diagnosis }}' => $diagnosis,
        '{{ icd10 }}' => $icd10,
        '{{ dateoffilling }}' => $dateoffilling,
        '{{ specialtyofdoctor }}' => $specialtyofdoctor,
        '{{ doctorname }}' => $doctorname,
        '{{ dateofdiagnosis }}' => $dateofdiagnosis,
        '{{ primarydiagnosis }}' => $primarydiagnosis,
        '{{ typeoffinding }}' => $typeoffinding,
        '{{ startdispanser }}' => $startdispanser,
        '{{ stopdispanser }}' => $stopdispanser,
        '{{ stopreason }}' => $stopreason,
        '{{ patientname }}' => $patientname,
        '{{ sex }}' => $sex,
        '{{ dob }}' => $dob,
        '{{ regsubj }}' => $regsubj,
        '{{ regstate }}' => $regstate,
        '{{ city }}' => $city,
        '{{ county }}' => $county,
        '{{ street }}' => $street,
        '{{ house }}' => $house,
        '{{ flat }}' => $flat,
        '{{ phone }}' => $phone,
        '{{ lgota }}' => $lgota,
        '{{ complimentarydis }}' => $complimentarydis,
        '{{ appoint1 }}' => $appoint1,
        '{{ came1 }}' => $came1,
        '{{ appoint2 }}' => $appoint2,
        '{{ came2 }}' => $came2,
        '{{ appoint3 }}' => $appoint3,
        '{{ came3 }}' => $came3,
        '{{ appoint4 }}' => $appoint4,
        '{{ came4 }}' => $came4,
        '{{ appoint5 }}' => $appoint5,
        '{{ came5 }}' => $came5,
        '{{ appoint6 }}' => $appoint6,
        '{{ came6 }}' => $came6,
        '{{ appoint7 }}' => $appoint7,
        '{{ came7 }}' => $came7,
        '{{ appoint8 }}' => $appoint8,
        '{{ came8 }}' => $came8,
        '{{ appoint9 }}' => $appoint9,
        '{{ came9 }}' => $came9,
        '{{ appoint10 }}' => $appoint10,
        '{{ came10 }}' => $came10,
        '{{ appoint11 }}' => $appoint11,
        '{{ came11 }}' => $came11,
        '{{ appoint12 }}' => $appoint12,
        '{{ came12 }}' => $came12,
        '{{ appoint13 }}' => $appoint13,
        '{{ came13 }}' => $came13,
        '{{ appoint14 }}' => $appoint14,
        '{{ came14 }}' => $came14,
        '{{ diagchdate1 }}' => $diagchdate1,
        '{{ diagchform1 }}' => $diagchform1,
        '{{ diagchicd1 }}' => $diagchicd1,
        '{{ diagchdoctor1 }}' => $diagchdoctor1,
        '{{ diagchdate2 }}' => $diagchdate2,
        '{{ diagchform2 }}' => $diagchform2,
        '{{ diagchicd2 }}' => $diagchicd2,
        '{{ diagchdoctor2 }}' => $diagchdoctor2,
        '{{ diagchdate3 }}' => $diagchdate3,
        '{{ diagchform3 }}' => $diagchform3,
        '{{ diagchicd3 }}' => $diagchicd3,
        '{{ diagchdoctor3 }}' => $diagchdoctor3
        
    );
    
    for ($i = 1; $i <= $maxN; $i++) {
        $event = $row['event' . $i];
        $eventstart = $row['eventstart' . $i];
        $eventdoc = $row['eventdoc' . $i];
    
        $replacements['{{ event' . $i . ' }}'] = $event;
        $replacements['{{ eventstart' . $i . ' }}'] = $eventstart;
        $replacements['{{ eventdoc' . $i . ' }}'] = $eventdoc;
        
        
    }



    // Текущая дата и время
    $timestamp = date('Y-m-d H:i:s');
    // Вывести отладочную информацию
    error_log("[$timestamp] Начало генерации PDF");
    /**Подставляем нужные данные в template.html */
    $html = file_get_contents($templateFile);
    error_log("[$timestamp] Получение файла");
    $html = strtr($html, $replacements);
    error_log("[$timestamp] Замена переменных");
    $dompdf->loadHtml($html);


    $dompdf->render();
    header("Content-Type: application/pdf");
    header("Content-Disposition: inline; filename=\"$patientname.pdf\"");
        $dompdf->stream("$patientname.pdf", ["Attachment" => 0]);
            ?>