<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "izaz_15241";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
