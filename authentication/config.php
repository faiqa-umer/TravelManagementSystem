<?php
$servername = "localhost";
$username = "root";
$password = "";  
$dbname = "travel_management_system";

$conn = mysqli_connect($servername, $username, $password, $dbname,3307);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
