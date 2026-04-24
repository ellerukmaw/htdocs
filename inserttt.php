<?php
$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "is222";

$connect = mysqli_connect($host, $dbuser, $dbpass, $dbname, '3306');

if($connect){
	echo "Connect Success <br>";
}else{
	echo "Connect Failed";
}

$sql = "INSERT INTO Internships 
(studentID, firstName, lastName, email, term, company, address, province, startDate, endDate, contact)
VALUES 
('67101010611', 'Moss', 'Jomtrai', 'Moss.Jom@gmail.com', '1/2025', 'IS Company', 'Bangkok', 'Bangkok', '2025-01-01', '2025-03-31', 'MickyMouse 0872345678')";

if ($connect->query($sql) === TRUE) {
  echo "New record created successfully ";
} else {
  echo "Error: " . $sql . "<br>" . $connect->error;
}

$connect->close();
?>