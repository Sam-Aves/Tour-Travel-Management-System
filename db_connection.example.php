<?php
// Database connection configuration
// Copy this file to db_connection.php and fill in your credentials.
// db_connection.php is gitignored and should NEVER be committed.

$servername = "localhost";        // Usually 'localhost' for XAMPP
$username   = "root";             // Default XAMPP username
$password   = "";                 // Default XAMPP password (empty)
$dbname     = "tour_travel_db";   // Your database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
