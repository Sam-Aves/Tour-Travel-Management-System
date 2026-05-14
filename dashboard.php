<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start the session to access user data
session_start();

// Check if the user is logged in by verifying session variables
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');
        
        :root {
            --orange: #ffa500; /* Define the primary color */
            --white: #ffffff; /* Define the background color */
        }

        body {
            /* Diagonal cross-pattern background using linear gradient */
            background: 
                linear-gradient(45deg, transparent 49%, var(--orange) 49% 51%, transparent 51%), 
                linear-gradient(-45deg, transparent 49%, var(--orange) 49% 51%, transparent 51%);
            background-size: 3em 3em; /* Size of the pattern grid */
            background-color: var(--white); /* Fallback solid background color */
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .welcome-container {
            background: var(--orange);
            color: var(--white);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
            animation: slideInBottom 1s ease-out; /* Slide-in effect for container */
        }

        .welcome-container h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            animation: fadeSlideDown 1.2s ease-out; /* Fade-slide animation for title */
        }

        .welcome-container p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            animation: fadeIn 1.5s ease-out; /* Fade-in for message */
        }

        .btn-homepage {
            background-color: var(--white);
            border: solid 2px var(--orange);
            color: var(--orange);
            font-size: 1rem;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            animation: fadeIn 2s ease-out; /* Button fade-in */
        }

        .btn-homepage:hover {
            background-color: var(--orange);
            color: var(--white);
            transform: scale(1.1); /* Button pulse effect */
            box-shadow: 0 0 15px var(--orange); /* Glow effect */
        }

        /* Keyframes for animations */
        @keyframes slideInBottom {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes fadeSlideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive adjustments */
        @media screen and (max-width: 768px) {
            .welcome-container {
                padding: 20px;
            }

            .welcome-container h1 {
                font-size: 2rem;
            }

            .btn-homepage {
                font-size: 0.9rem;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>

<!-- Welcome message container -->
<div class="welcome-container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>You are successfully logged in.</p>
    <a href="index.php" class="btn-homepage">Go to Homepage</a>
</div>

</body>
</html>