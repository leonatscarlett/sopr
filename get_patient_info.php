<?php
 
 // Получаем СНИЛС из запроса POST
 $snils = $_POST['snilss'];
 
 $conn = mysqli_connect('localhost', 'collector', 'connector', 'soprdb');

 // Проверка подключения к базе данных
 if (!$conn) {
     die("Ошибка подключения: " . mysqli_connect_error());
 }
 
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
  for ($i = 1; $i <= 14; $i++) {
      $appointField = 'appoint' . $i;
      $cameField = 'came' . $i;
      if (!empty($row[$appointField])) {
          $appointDates[$i] = $row[$appointField];
      }
      if (!empty($row[$cameField])) {
          $cameDates[$i] = $row[$cameField];
      }
  }
  // Находим дату последнего посещения
  arsort($appointDates);
  foreach ($appointDates as $appointN => $appointDate) {
      if (!empty($appointDate)) {
          $lastAppoint = $appointN;
          $lastAppointDate = $appointDate;
          break;
      }
  }
  // Находим дату последней явки
  arsort($cameDates);
  foreach ($cameDates as $cameN => $cameDate) {
      if (!empty($cameDate)) {
          $lastCame = $cameN;
          $lastCameDate = $cameDate;
          break;
      }
  }
  echo $patientname . ', последнее посещение (' . $lastAppoint . ') - ' . $lastAppointDate . ', явился(лась) (' . $lastCame . ') - ' . $lastCameDate;
} else {
  echo "Пациент не найден.";
}

// Закрываем соединение с базой данных
mysqli_close($conn);
?>