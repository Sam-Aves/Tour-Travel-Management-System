<?php
// Start session to store user info
session_start();

// Include the database connection
include('db_connection.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not logged in
    header("Location: login.html");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $place_name = $_POST['place_name']; // This is the read-only field
    $number_of_guests = $_POST['number_of_guests'];
    $arrival_date = $_POST['arrival_date'];
    $leaving_date = $_POST['leaving_date'];
    $total_cost = $_POST['total_cost'];
    $user_id = $_SESSION['user_id']; // Get user_id from session

    // Store place name in session
    $_SESSION['place_name'] = $place_name;

    // Insert the booking into the database
    $sql = "INSERT INTO bookings (user_id, place_name, number_of_guests, arrival_date, leaving_date, total_cost) 
            VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("isissd", $user_id, $place_name, $number_of_guests, $arrival_date, $leaving_date, $total_cost);

        // Execute the statement
        if ($stmt->execute()) {
            // Booking successful, redirect to success page
            header("Location: booking_success.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement.";
    }
}

$conn->close();
?>
