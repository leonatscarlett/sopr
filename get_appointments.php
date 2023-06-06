<?php

// подключаемся к базе данных
$dbserver = 'localhost';
$dbuser = 'collector';
$dbpassword = 'connector';
$dbname = 'soprdb';
$mysqli = new mysqli($dbserver, $dbuser, $dbpassword, $dbname);
if(mysqli_connect_errno()) {
 echo "Failed to connect to MySQL: " . mysqli_connect_error();
 exit();
}

// получаем snils из запроса
$snils = $_POST['snils'];

// получаем даты посещений из базы данных и записываем их в массив
$query = "SELECT appoint1, appoint2, appoint3, appoint4, appoint5, appoint6, appoint7, came1, came2, came3, came4, came5, came6, came7 FROM patientdb WHERE snils='$snils'";
$result = $mysqli->query($query);
$data = array();
if($result->num_rows == 1) {
 $row = $result->fetch_assoc();
 for($i = 1; $i <= 7; $i++) {
  $data['appoint'.$i] = $row['appoint'.$i];
  $data['came'.$i] = $row['came'.$i];
 }
}

// закрываем соединение с базой данных
$mysqli->close();

// отправляем массив с датами обратно на клиент
echo json_encode($data);

?>
<!DOCTYPE  html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru"><head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @font-face {
            font-family: 'Times New Roman';
            font-style: normal;
            font-weight: normal;
            src: "/times.ttf" format('truetype');
        }
        </style>
   <style type="text/css">
 .s_1 { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 8pt; }
 .s_2 { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 .s_3 { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: underline; font-size: 10pt; }
 .s_16 { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: underline; font-size: 10pt; }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
 <form id="dates-form">
  <table style="width:100%;border-collapse:collapse;font-family:Times New Roman;">
   <tr style="border:1px solid black;">
    <td colspan="8" style="text-align:center;">Даты посещений</td>
   </tr>
   <tr style="border:1px solid black;">
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:25%;">Назначено явиться</td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint1"></td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint2"></td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint3"></td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint4"></td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint5"></td>
    <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint6"></td>
    <td style="border-bottom:1px solid black;width:12.5%;"><input type="date" name="appoint7"></td>
   </tr>
   <tr style="border:1px solid black;">
    <td style="border-right:1px solid black;width:25%;">Явился(лась)</td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came1"></td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came2"></td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came3"></td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came4"></td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came5"></td>
    <td style="border-right:1px solid black;width:12.5%;"><input type="date" name="came6"></td>
    <td style="width:12.5%;"><input type="date" name="came7"></td>
   </tr>
  </table>
  <button type="submit">Отправить</button>
  <input type="hidden" name="snils">
 </form>
 <script>
  $(document).ready(function() {
   $('#dates-form').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
     type: 'post',
     url: 'process.php',
     data: $('#dates-form').serialize(),
     success: function(response) {
      alert(response);
     }
    });
   });

   var snils = getParameterByName('snils');
   if(snils) {
    $('input[name="snils"]').val(snils);
    $.ajax({
     type: 'post',
     url: 'get_appointments.php',
     data: { snils: snils },
     dataType: 'json',
     success: function(data) {
      for(var key in data) {
       if(data[key]) {
        $('input[name="'+key+'"]').val(data[key]);
       }
      }
     }
    });
   }
  });

  function getParameterByName(name, url) {
   if (!url) url = window.location.href;
   name = name.replace(/[\[\]]/g, '\\$&');
   var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
    results = regex.exec(url);
   if (!results) return null;
   if (!results[2]) return '';
   return decodeURIComponent(results[2].replace(/\+/g, ' '));
  }
 </script>
</body>
</html>