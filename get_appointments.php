<?php
function getAppointments($snils) {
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
// формируем запрос к базе данных
  // получаем snils из формы на предыдущей странице
  $snils = $_POST['snils'];
$query = "SELECT appoint1, appoint2, appoint3, appoint4, appoint5, appoint6, appoint7 FROM patientdb WHERE snils='$snils'";
$result = $mysqli->query($query);
$data = array();
if($result->num_rows == 1) {
  // получаем данные из базы данных и записываем их в массив
  $row = $result->fetch_assoc();
  $data['appoint1'] = $row['appoint1'];
  $data['appoint2'] = $row['appoint2'];
  $data['appoint3'] = $row['appoint3'];
  $data['appoint4'] = $row['appoint4'];
  $data['appoint5'] = $row['appoint5'];
  $data['appoint6'] = $row['appoint6'];
  $data['appoint7'] = $row['appoint7'];



// получаем даты посещений для заполнения таблицы
$data = getAppointments($snils);

// заменяем переменные в таблице на селекторы даты
foreach($data as $key => $value) {
  if($value != null) {
    // если в базе данных есть дата, то показываем селектор даты с этой датой
    $selector = '<input type="date" name="'.$key.'" value="'.$value.'">';
  } else {
    // иначе показываем просто селектор даты
    $selector = '<input type="date" name="'.$key.'">';
  }
  
  // заменяем переменную в таблице на селектор даты
  $table = str_replace('{{ '.$key.' }}', $selector, $table);
}
}

// закрываем соединение с базой данных
$mysqli->close();

return $data;
}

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
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint1 }}</td>
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint2 }}</td>
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint3 }}</td>
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint4 }}</td>
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint5 }}</td>
       <td style="border-right:1px solid black;border-bottom:1px solid black;width:12.5%;">{{ appoint6 }}</td>
       <td style="border-bottom:1px solid black;width:12.5%;">{{ appoint7 }}</td>
    </tr>
    <tr style="border:1px solid black;">
       <td style="border-right:1px solid black;width:25%;">Явился(лась)</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came1 }}</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came2 }}</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came3 }}</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came4 }}</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came5 }}</td>
       <td style="border-right:1px solid black;width:12.5%;">{{ came6 }}</td>
       <td style="width:12.5%;">{{ came7 }}</td>
    </tr>
 </table></br>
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