<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine_name = $_POST['medicine_name'];
    $dosage = $_POST['dosage'];
    $reminder_time = $_POST['reminder_time'];
    $email = $_POST['email'];

    $sql = "INSERT INTO medications (medicine_name, dosage, reminder_time, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $medicine_name, $dosage, $reminder_time, $email);
        if ($stmt->execute()) {
            $_SESSION['success_msg'] = "Medication added successfully!";
        } else {
            $_SESSION['error_msg'] = "Error adding medication.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_msg'] = "Database error.";
    }

    $conn->close();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medications - Medication Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 400px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .title, .navigation {
            background: blue;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        .navigation a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .add-btn {
            background: green;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .success-msg {
            color: green;
            font-weight: bold;
        }
        .error-msg {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="title">Medication Reminder System</h2>
        
        <div class="navigation">
            <a href="dashboard.php">Dashboard</a> | 
            <a href="medications.php">Saved Medications</a> | 
            <a href="logout.php">Logout</a>
        </div>

        <?php
        if (isset($_SESSION['success_msg'])) {
            echo "<p class='success-msg'>" . $_SESSION['success_msg'] . "</p>";
            unset($_SESSION['success_msg']);
        }
        if (isset($_SESSION['error_msg'])) {
            echo "<p class='error-msg'>" . $_SESSION['error_msg'] . "</p>";
            unset($_SESSION['error_msg']);
        }
        ?>

        <form action="index.php" method="post">
            <label>Medication Name:</label>
            <input type="text" name="medicine_name" required>

            <label>Dosage:</label>
            <input type="text" name="dosage" required>

            <label>Reminder Time:</label>
            <input type="time" name="reminder_time" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <button type="submit" class="add-btn">Add Medication</button>
        </form>
    </div>
</body>
</html>