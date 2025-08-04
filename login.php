<?php
session_start();
ob_start();
include 'db_connect.php';

// Ensure database connection is successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $entered_password = trim($_POST['password']);

    if (empty($username) || empty($entered_password)) {
        $_SESSION['error_msg'] = "Please enter both username and password.";
        header("Location: login.php");
        exit();
    } else {
        $stmt = $conn->prepare("SELECT `password` FROM users WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($stored_hashed_password);
                $stmt->fetch();

                if (password_verify($entered_password, $stored_hashed_password)) {
                    $_SESSION["admin"] = true;
                    $_SESSION["username"] = $username;
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $_SESSION['error_msg'] = "Invalid username or password.";
                }
            } else {
                $_SESSION['error_msg'] = "User not found.";
            }
            $stmt->close();
        } else {
            $_SESSION['error_msg'] = "Database query failed.";
        }
    }
    header("Location: login.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Medication Reminder</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="login-container">
        <h2>Admin Login</h2>

        <?php
        if (isset($_SESSION['error_msg'])) {
            echo "<p class='error-msg'>" . $_SESSION['error_msg'] . "</p>";
            unset($_SESSION['error_msg']);
        }
        ?>

        <form action="login.php" method="post">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

</body>
</html>
