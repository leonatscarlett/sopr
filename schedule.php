<?php
// Connect to your SQL database
$servername = "localhost";
$username = "collector";
$password = "connector";
$dbname = "soprdb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: ". $conn->connect_error);
}

// получаем значение месяца из формы
$month = $_POST['month'];
$year = $_POST['month'];

// приводим значение к формату год-месяц
$month_month = date("m", strtotime($month));
$year_year = date("Y", strtotime($year));

// Prepare the SQL query to check for data in each column
$sql_check = "SELECT appoint1, appoint2, appoint3, appoint4, appoint5, appoint6, appoint7, appoint8, appoint9, appoint10, appoint11, appoint12, appoint13, appoint14
              FROM patientdb
              WHERE MONTH(CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END) =?
              AND YEAR(CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END) =?";

// Prepare the SQL query to get the snils and patient name from the same database
$sql_get = "SELECT snils, patientname
            FROM patientdb
            WHERE MONTH(CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END) =?
            AND YEAR(CASE WHEN appoint1 IS NULL THEN DATE('1900-01-01') ELSE appoint1 END) =?";

// Prepare the statement to check for data in each column
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ss", $month_month, $year_year);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

// Prepare the statement to get the snils and patient name from the same database
$stmt_get = $conn->prepare($sql_get);
$stmt_get->bind_param("ss", $month_month, $year_year);

// Initialize variables to keep track of the number of rows and the snils and patient name
$num_rows = 0;
$snils = array();
$patientname = array();

// Loop through each column in the result set
while ($row = $result_check->fetch_assoc()) {
  // Loop through each non-null value in the column
  foreach ($row as $value) {
    if ($value!== null) {
      // Check if the value is the same as the month and year entered
      if (date("m-Y", strtotime($value)) == $month_month. "-". $year_year) {
        // If the value is the same, get the snils and patient name from the same database
        $stmt_get->bind_param("ss", $month_month, $year_year);
        $stmt_get->execute();
        $result_get = $stmt_get->get_result();
        while ($row_get = $result_get->fetch_assoc()) {
          $snils[] = $row_get['snils'];
          $patientname[] = $row_get['patientname'];
        }
        $num_rows++;
        break;
      }
    }
  }
}

// Print the table with the snils and patient name
echo "<table>";
echo "<tr><th>SNILS</th><th>Patient Name</th></tr>";
for ($i = 0; $i < $num_rows; $i++) {
  echo "<tr><td>". $snils[$i]. "</td><td>". $patientname[$i]. "</td></tr>";
}
echo "</table>";

$conn->close();
?>