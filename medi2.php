<?php
include 'db_connect.php'; // Make sure this file connects to your DB

$success_msg = "";
$error_msg = "";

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
            $success_msg = "✅ Medication added successfully!";
        } else {
            $error_msg = "❌ Error adding medication.";
        }
        $stmt->close();
    } else {
        $error_msg = "❌ Database error.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medications - Medication Reminder</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> 
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('add.png'); /* Replace with your background image */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #333;
        }

        nav {
            background-color: rgba(55, 52, 249, 0.72);
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav .nav-links {
            display: flex;
            gap: 15px;
        }

        nav .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav .nav-links a:hover {
            background-color: #0056b3;
        }

        nav .logout-btn {
            background-color: #ff4d4d;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 16px;
        }

        nav .logout-btn:hover {
            background-color: #cc0000;
        }

        .container {
            background-color: rgba(255, 255, 255);
            width: 440px;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
            margin: 20px auto;
        }

        .title {
            background:rgb(103, 106, 255);
            color: white;
            padding: 15px;
            font-size: 22px;
            border-radius: 10px 10px 0 0;
        }

        .navigation {
            background: #007BFF;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
        }

        .navigation a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
        }

        form {
            margin-top: 20px;
            margin-right:20px;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            margin-top: 5px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #007BFF;
            outline: none;
        }

        .add-btn {
            background-color: #28a745;
            color: white;
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-left:10px;
        }

        .add-btn:hover {
            background-color: #218838;
        }

        .success-msg, .error-msg {
            margin-top: 15px;
            font-weight: bold;
            padding: 10px;
            border-radius: 6px;
        }

        .success-msg {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<nav>
        <div class="logo">
            <h1>Medication Reminder</h1>
        </div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            
            <a href="medications.php">View Medications</a>
            
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>

    <div class="container">
        
        <div class="title">Schedule medication with reminder</div>

        <?php if ($success_msg): ?>
            <div class="success-msg"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        
        <?php if ($error_msg): ?>
            <div class="error-msg"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Medication Name:</label>
            <input type="text" name="medicine_name" required>

            <label>Dosage:</label>
            <input type="text" name="dosage" required>

            <label>Reminder Time:</label>
            <input type="time" name="reminder_time" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <button type="submit" class="add-btn">
                <i class="fas fa-plus-circle"></i> Add Medication
            </button>
        </form>
    </div>
</body>
</html>
