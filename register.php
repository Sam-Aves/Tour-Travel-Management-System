<?php
// Include the database connection
include('db_connection.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $email = strtolower(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

    // Prepare the SQL query to insert user data into the database
    $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";

    // Prepare and bind the SQL statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $password);

        // Execute the statement
        if ($stmt->execute()) {
            // On success, show the message and login button
            echo "<div class='welcome-container'>
                    <h1>Welcome, $first_name $last_name!</h1>
                    <p>You have successfully registered.</p>
                    <a href='login.html' class='btn-homepage'>Go to Login</a>
                    <blockquote class='quote'>Thank you for choosing us!</blockquote>
                  </div>";
        } else {
            echo "<div class='message error'>Error: " . $stmt->error . "</div>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<div class='message error'>Error preparing the query.</div>";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <!-- Inline CSS for styling -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

        /* Define custom orange color using CSS variable */
        :root {
            --orange: #ff8c00; /* Custom orange color */
        }

        body {
            background: linear-gradient(90deg, transparent 24%,#e67e18 25%, #ff8c00 30%, transparent 31%, transparent 39%,#e67e18 40%, #e67e18 45%, transparent 45%),
                        linear-gradient(180deg, transparent 24%,#e67e18 25%, #e67e18 30%, transparent 31%, transparent 39%,#e67e18 40%, #e67e18 45%, transparent 45%);
            background-size: 3em 3em;
            background-color: #ffffff;
            opacity: 1;
            font-family: 'Nunito', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Welcome container styling */
        .welcome-container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            width: 80%;
            max-width: 600px;
            text-align: center;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1.5s ease-out; /* Fade-in animation */
        }

        .welcome-container h1 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--orange);
            animation: slideDown 1s ease-out; /* Slide-down animation */
        }

        .welcome-container p {
            font-size: 1.1rem;
            margin-bottom: 25px;
            color: #333;
            animation: fadeIn 2s ease-out; /* Fade-in animation */
        }

        /* Login button styling */
        .btn-homepage {
            display: inline-block;
            background-color: var(--orange);
            color: white;
            padding: 10px 20px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-homepage:hover {
            background-color: #cc7000;
            color: white;
            transform: scale(1.1) translateY(-3px); /* Bounce effect */
        }

        .quote {
            margin-top: 30px;
            font-style: italic;
            color: #555;
            font-size: 1.2rem;
            border-left: 4px solid var(--orange);
            padding-left: 20px;
            line-height: 1.5;
            animation: fadeIn 3s ease-out; /* Fade-in animation */
        }

        /* Keyframes for animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    
</body>
</html>