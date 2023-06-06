<?php
 
 // Получаем СНИЛС из запроса POST
 $snils = $_POST['snilss'];
 
 $conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

 // Проверка подключения к базе данных
 if (!$conn) {
     die("Ошибка подключения: " . mysqli_connect_error());
 }
 
  // Получаем информацию о пациенте
  $query = "SELECT * FROM patientdb WHERE snils='$snils'";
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
   for ($i = 0; $i < 14; $i++) {
    $appointField = 'appoint' . ($i+1);
    $cameField = 'came' . ($i+1);
    $appointResult = mysqli_query($conn, "SELECT $appointField FROM patientdb WHERE snilss='$snils'");
    $cameResult = mysqli_query($conn, "SELECT $cameField FROM patientdb WHERE snilss='$snils'");
    $appointDate = mysqli_fetch_assoc($appointResult)[$appointField];
    $cameDate = mysqli_fetch_assoc($cameResult)[$cameField];
    if (!empty($appointDate) && !empty($cameDate)) {
        $appointDates[] = date_create($appointDate);
        $cameDates[] = date_create($cameDate);
    }
   }
   $lastDate = max(array_merge($appointDates, $cameDates));
   $lastCameIndex = array_search($lastDate, $cameDates);
   $lastAppointIndex = array_search($lastDate, $appointDates);
   if ($lastCameIndex !== false) {
    $lastCame = 'came' . ($lastCameIndex + 1);
   } else {
    $lastCame = '-';
   }
   if ($lastAppointIndex !== false) {
    $lastAppoint = 'appoint' . ($lastAppointIndex + 1);
   } else {
    $lastAppoint = '-';
   }
   echo $patientname . ', последнее посещение ' . $lastAppoint . ' - ' . date_format($lastDate, 'Y-m-d') . ', явился ' . $lastCame . ' - ' . date('Y-m-d');
  } else {
   echo "Пациент не найден.";
  }
  
  // Закрываем соединение с базой данных
  mysqli_close($conn);
 ?>