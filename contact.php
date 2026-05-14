<?php
// Include the database connection
include 'db_connection.php';

// Start the session
session_start();

// Check if user_id is set in session to verify if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If the user is not logged in, redirect them to the login page
    header("Location: login.html");
    exit();  // Stop further execution of the script
}

// Get the user_id from session
$user_id = $_SESSION['user_id'];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $name = $_POST['name'] ?? '';
    $email_input = $_POST['email'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate all fields
    if (empty($name) || empty($email_input) || empty($phone_number) || empty($subject) || empty($message)) {
        die("Error: All fields are required.");
    }

    // Fetch the email associated with the user_id from the session
    $user_query = "SELECT email FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $user_query);

    if (!$stmt) {
        die("Error preparing the query: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $email);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // Check if the user exists (i.e., the email is fetched)
    if (empty($email)) {
        die("Error: User not found.");
    }

    // Check if the email from the form matches the session email
    if ($email_input !== $email) {
        die("Error: Email does not match the logged-in user.");
    }

    // Prepare the query to insert contact data
    $contact_query = "INSERT INTO contacts (user_id, name, email, phone_number, subject, message) 
                      VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $contact_query);

    if (!$stmt) {
        die("Error preparing the query: " . mysqli_error($conn));
    }

    // Bind the parameters
    mysqli_stmt_bind_param($stmt, 'isssss', $user_id, $name, $email_input, $phone_number, $subject, $message);

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        header("Location: contact_success.php");
        exit; // Stop further execution of the script
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    // Close the statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>