<?php
include('db_connection.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    $sql = "SELECT user_id, first_name, password FROM users WHERE email = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $first_name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id']   = $user_id;
                $_SESSION['user_name'] = $first_name;

                echo "<div class='welcome-container'>
                        <h1>Welcome back, $first_name!</h1>
                        <p>You have successfully logged in.</p>
                        <a href='index.php' class='btn-homepage'>Go to Homepage</a>
                        <blockquote class='quote'>Adventure awaits — let's explore!</blockquote>
                      </div>";
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "No account found with this email.";
        }
        $stmt->close();
    } else {
        $error = "Database error. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

    :root { --orange: #ff8c00; }

    body {
      background: linear-gradient(90deg, transparent 24%, #e67e18 25%, #ff8c00 30%, transparent 31%, transparent 39%, #e67e18 40%, #e67e18 45%, transparent 45%),
                  linear-gradient(180deg, transparent 24%, #e67e18 25%, #e67e18 30%, transparent 31%, transparent 39%, #e67e18 40%, #e67e18 45%, transparent 45%);
      background-size: 3em 3em;
      background-color: #ffffff;
      font-family: 'Nunito', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .welcome-container {
      background-color: white;
      padding: 40px;
      border-radius: 12px;
      width: 80%;
      max-width: 600px;
      text-align: center;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.1);
      animation: fadeIn 1.5s ease-out;
    }

    .welcome-container h1 {
      font-size: 2rem;
      margin-bottom: 15px;
      color: var(--orange);
      animation: slideDown 1s ease-out;
    }

    .welcome-container p {
      font-size: 1.1rem;
      margin-bottom: 25px;
      color: #333;
    }

    .error-box {
      background: #fff0f0;
      border: 1px solid #ffaaaa;
      color: red;
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 1rem;
    }

    .btn-homepage {
      display: inline-block;
      background-color: var(--orange);
      color: white;
      padding: 10px 20px;
      font-weight: bold;
      text-decoration: none;
      border-radius: 5px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-homepage:hover {
      background-color: #cc7000;
      color: white;
      transform: scale(1.1) translateY(-3px);
    }

    .quote {
      margin-top: 30px;
      font-style: italic;
      color: #555;
      font-size: 1.2rem;
      border-left: 4px solid var(--orange);
      padding-left: 20px;
      line-height: 1.5;
      animation: fadeIn 3s ease-out;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  </style>
</head>
<body>
  <?php if (!empty($error)): ?>
    <div class='welcome-container'>
      <div class='error-box'><?php echo htmlspecialchars($error); ?></div>
      <a href='login.html' class='btn-homepage'>Try Again</a>
    </div>
  <?php endif; ?>
</body>
</html>