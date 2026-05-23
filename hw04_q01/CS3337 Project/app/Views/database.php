<?php

$host = "localhost";
$dbname = "CS3337";
$username = "root";
$password = "Creeper123";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_errno) {
    die("Connection error: " . $conn->connect_error);
}

return $conn;