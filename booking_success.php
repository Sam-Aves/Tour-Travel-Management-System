<?php
// Start session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if the user is not logged in
    header("Location: login.html");
    exit();
}

// Retrieve the place name from the session (set during booking)
$place_name = isset($_SESSION['place_name']) ? $_SESSION['place_name'] : 'Unknown Destination';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Successful</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

        :root {
            --orange: #ffa500;
            --dark-overlay: rgba(0, 0, 0, 0.5);
            --white: #fff;
            --dark-gray: #333;
        }

        * {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-transform: capitalize;
            outline: none;
            border: none;
            text-decoration: none;
            transition: all 0.2s linear;
        }

*::selection {
    background: var(--orange);
    color: var(--white);
}

html {
    font-size: 62.5%;
    overflow-x: hidden;
    scroll-behavior: smooth;
}

body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: url('Travelpic2.jpeg');
    background-size: cover;
    background-position: center;
    position: relative;
    color: var(--white);
}

/* Overlay */
body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--dark-overlay);
    z-index: 1;
}

/* Container */
.container {
    position: relative;
    z-index: 2;
    text-align: center;
    background-color: rgba(255, 255, 255, 0.1);
    padding: 3rem;
    border-radius: 1rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    max-width: 50rem;
    width: 90%;
    backdrop-filter: blur(8px);
}

h1 {
    font-size: 3rem;
    margin-bottom: 2rem;
    line-height: 1.5;
    color: var(--white);
}

.btn {
    padding: 1.2rem 3.5rem;
    background-color: var(--orange);
    color: var(--white);
    text-decoration: none;
    border-radius: 0.5rem;
    font-size: 1.8rem;
    cursor: pointer;
    margin: 1rem 0.5rem;
    display: inline-block;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.btn:hover {
    background-color: rgba(255, 165, 0, 0.7);
    color: var(--orange);
}

/* Quote */
.quote {
    font-size: 1.6rem;
    margin-top: 3rem;
    color: #f2f2f2;
    font-style: italic;
}

/* Responsive Design */
@media (max-width: 768px) {
    h1 {
        font-size: 2.5rem;
    }

    .btn {
        font-size: 1.6rem;
        padding: 1rem 2.5rem;
    }

    .quote {
        font-size: 1.4rem;
    }
}

    </style>
</head>
<body>

<div class="container">
    <h1>Your booking for <strong><?php echo htmlspecialchars($place_name); ?></strong> was successful!</h1>
    
    <!-- Navigation Buttons -->
    <a href="index.php" class="btn">Go to Home</a>
    <a href="logout.php" class="btn">Logout</a>
   <!-- Travel Quote -->
<div class="quote">"Travel not to escape life, but to connect more deeply with the Earth."</div>

</div>

</body>
</html>
