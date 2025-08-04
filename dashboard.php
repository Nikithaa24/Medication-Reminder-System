<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Medication Reminder System</title>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        /* Styling for Navigation Bar */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('dashboardimg.jpg'); /* Replace with your background image */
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

        .dashboard-container {
            padding: 20px;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.7);
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            max-width: 400px;
        }

        .dashboard-container h2 {
            color: #333;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .button-container button {
            padding: 15px 30px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-medication-btn {
            background-color: #28a745;
            color: white;
        }

        .add-medication-btn:hover {
            background-color: #218838;
        }

        .view-medication-btn {
            background-color:rgb(93, 101, 248);
            color: white;
        }

        .view-medication-btn:hover {
            background-color:rgb(65, 9, 247);
        }
    </style>
</head>
<body class="dashboard-body">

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

    <div class="dashboard-container">
        <h2>Welcome, Admin!</h2>
        <p>Manage your medications easily.</p>
        
        <div class="button-container">
            <button onclick="window.location.href='medi2.php'" class="add-medication-btn">
                Add Medication
            </button>
            <button onclick="window.location.href='medications.php'" class="view-medication-btn">
                View Medications
            </button>
        </div>
    </div>

</body>
</html>