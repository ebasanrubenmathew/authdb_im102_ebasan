<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "authdb_im102_ebasan";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
