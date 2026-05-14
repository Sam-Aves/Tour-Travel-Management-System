<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Sent</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

        :root {
            --orange: #ffa500;
            --dark-bg: #333;
            --white: #fff;
            --light-bg: #f7f7f7;
            --shadow: rgba(0, 0, 0, 0.2);
        }

        * {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
            border: none;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        /* Add background image and overlay */
        body {
            background-image: url('https://images.unsplash.com/photo-1528543606781-2f6e6857f318?q=80&w=1530&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'); /* Replace with your image URL */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            font-size: 1.6rem;
            line-height: 1.6;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Overlay for better text visibility */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Dark overlay */
            z-index: -1;
        }

        section.success {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            flex-grow: 1;
        }

        .content {
            background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent white */
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 4px 10px var(--shadow);
            max-width: 50rem;
            margin: 2rem;
            transition: transform 0.3s ease-in-out;
        }

        .content:hover {
            transform: translateY(-1rem);
        }

        .content h1 {
            font-size: 3rem;
            color: var(--orange);
            margin-bottom: 1.5rem;
        }

        .content p {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .quote-container {
            background-color: rgba(255, 255, 255, 0.5); /* Slightly transparent white */
            padding: 1rem 3rem;
            margin-top: 2rem; /* Add some space above the quote */
            border-radius: 1rem;
            box-shadow: 0 4px 10px var(--shadow);
            max-width: 40rem;
            margin: 0 auto;
        }

        .quote-container .quote {
            font-style: italic;
            font-size: 2rem;
            color: var(--orange);
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 1rem 3rem;
            background-color: var(--orange);
            color: var(--white);
            font-size: 1.7rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            text-decoration: none;
        }

        .btn:hover {
            background-color: darkorange;
        }

    </style>
</head>
<body>

    <!-- Success Section -->
    <section class="success">
        <!-- Content -->
        <div class="content">
            <h1>Message Successfully Sent</h1>
            <p>Your message has been successfully sent. We will get back to you as soon as possible.</p>
            <a href="index.php" class="btn">Go to Home Page</a>
        </div>

        <!-- Quote Section Below the Content -->
        <div class="quote-container">
        <p class="quote">"The world is a book, and those who do not travel read only one page." <br> — Saint Augustine</p>

        </div>
    </section>

</body>
</html>
