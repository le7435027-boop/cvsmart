<?php

$host = ".byethost7.com";
$username = "b7_42416697";
$password = "Taothichhoc1";
$database = "b7_42416697_cvsmart";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>