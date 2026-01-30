<?php
$name = $_POST['name'];
$email = $_POST['e-mail'];
$purpose = $_POST['purpose'];
$mobile = $_POST['mobile']
$department = $_POST['department'];
$date = $_POST['date'];
$time = $_POST['time'];

$servername = "localhost";
$username = "root";
$password = "";
$database = "appointment1";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
else{
    $stmt = $conn->prepare("insert into appointment_details(name, email, pupose, mobile, department, date, time) values(?,?,?,?,?,?,?)");

 $stmt->bind_param("sssisii", $name, $email,$purpose,$mobile,$department,$date,$time );
$stmt->execute();
echo"registration successfully...";
$stmt->close();     
$conn->close();
}


?>