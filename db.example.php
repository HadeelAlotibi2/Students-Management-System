
<?php
$host = sql101.infinityfree.com";
$username = "if0_43218965";
$password = "aabbccddee12345";
$database = "if0_43218965_student_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed");
}

$conn->set_charset("utf8mb4");
?>
