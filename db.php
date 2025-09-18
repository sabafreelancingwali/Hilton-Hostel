<!-- db.php -->
<?php
$servername = "localhost";
$username = "uxp2tzs9hrqjd";
$password = "ddmb1bzrxjkd";
$dbname = "dbjqien7egqlbp";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>