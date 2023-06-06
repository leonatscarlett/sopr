<?php
 
 // Получаем СНИЛС из запроса POST
 $snilss = $_POST['snilss'];
 
 $conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

 // Проверка подключения к базе данных
 if (!$conn) {
     die("Ошибка подключения: " . mysqli_connect_error());
 }
 
 // Получаем информацию о пациенте
 $query = "SELECT * FROM patientdb WHERE snilss='$snilss'";
 $result = mysqli_query($conn, $query);
 if (!$result) {
  die("Ошибка выполнения запроса: " . mysqli_error($conn));
 }
 
 if (mysqli_num_rows($result) > 0) {
  // Извлекаем данные пациента
  $row = mysqli_fetch_assoc($result);
  $patientname = $row['patientname'];
  $appointDates = array();
  $cameDates = array();
  for ($i = 1; $i <= 14; $i++) {
   $appointField = 'appoint' . $i;
   $cameField = 'came' . $i;
   $appointResult = mysqli_query($conn, "SELECT $appointField FROM patientdb WHERE snilss='$snilss'");
   $cameResult = mysqli_query($conn, "SELECT $cameField FROM patientdb WHERE snilss='$snilss'");
   $appointDates[] = mysqli_fetch_array($appointResult)[0];
   $cameDates[] = mysqli_fetch_array($cameResult)[0];
  }
  $maxN = 0;
  for ($i = 1; $i <= 14; $i++) {
   if (!empty($appointDates[$i-1]) && !empty($cameDates[$i-1])) {
    $maxN = $i;
   }
  }
  $lastAppoint = 'appoint' . $maxN;
  $lastCame = 'came' . $maxN;
  $lastDates = array($row[$lastAppoint], $row[$lastCame]);
  $lastDate = max($lastDates);
  $lastCameIndex = array_search($lastDate, $cameDates);
  $lastAppointIndex = array_search($lastDate, $appointDates);
  if ($lastCameIndex !== false) {
   $lastCame = $lastCameIndex;
  } else {
   $lastCame = '-';
  }
  if ($lastAppointIndex !== false) {
   $lastAppoint = $lastAppointIndex;
  } else {
   $lastAppoint = '-';
  }
  echo $patientname . ', последнее посещение ' . $lastAppoint . ' - ' . $lastDate . ', явился ' . $lastCame . ' - ' . date('Y-m-d');
} else {
 echo "Пациент не найден.";
}

// Закрываем соединение с базой данных
mysqli_close($conn);
?>