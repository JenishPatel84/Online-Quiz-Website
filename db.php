<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cricket_quiz_db";

$conn =  mysqli_connect($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
