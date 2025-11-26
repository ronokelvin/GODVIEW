<?php
// db.php — GODVIEW database connection

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'godview';

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>