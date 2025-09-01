<?php
$servername = "mysql";
$username = "myuser";
$password = "mypass";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to MySQL from PHP!";
?>
