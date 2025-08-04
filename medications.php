<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php'; // Include database connection

// Fetch medications from the database (include `id`)
$sql = "SELECT id, medicine_name, dosage, reminder_time, email FROM medications";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Medications</title>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:rgb(255, 255, 255);
            margin: 0;
            padding: 0;
            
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
            width: 80%;
            margin: 20px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .delete-btn {
            color: red;
            text-decoration: none;
            font-size: 16px;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="medications-body">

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
        <h2>View Saved Reminders Medications</h2>

        <?php if (!empty($_SESSION['success_msg'])) { ?>
            <p class='success-msg'><?php echo $_SESSION['success_msg']; ?></p>
            <?php unset($_SESSION['success_msg']); ?>
        <?php } ?>

        <?php if (!empty($_SESSION['error_msg'])) { ?>
            <p class='error-msg'><?php echo $_SESSION['error_msg']; ?></p>
            <?php unset($_SESSION['error_msg']); ?>
        <?php } ?>

        <table>
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Dosage</th>
                    <th>Reminder Time</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['dosage']); ?></td>
                        <td><?php echo date("h:i A", strtotime($row['reminder_time'])); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <!-- Edit button -->
                            <a href="edit_medication.php?id=<?php echo $row['id']; ?>" style="color: green; text-decoration: none; font-weight: normal; margin-right: 10px;">
                                Edit
                            </a>
                            <!-- Delete button -->
                            <a href="delete_medication.php?id=<?php echo $row['id']; ?>" class="delete-btn"
                               onclick="return confirm('Are you sure you want to delete this medication?');">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>

<?php $conn->close(); ?>