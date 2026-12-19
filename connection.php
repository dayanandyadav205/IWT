<?php
$host = "localhost";
$user = "root"; 
$password = "12345";
$database = "iwt_db";

$conn = mysqli_connect($host, $user, $password, $database);
if ($conn) {
    // echo "Connection successful";
}else {
    echo "connection failed";
}