<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fkpark";
$dbPort = 3306;
$conn = new mysqli($host, $user, $pass, $dbname, $dbPort);
if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error ;
}
?>