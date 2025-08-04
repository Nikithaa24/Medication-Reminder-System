<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php'; // Include DB connection

// Check if ID is provided
if (!isset($_GET['id'])) {
    $_SESSION['error_msg'] = "Invalid request.";
    header("Location: medications.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing data
$sql = "SELECT * FROM medications WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows !== 1) {
    $_SESSION['error_msg'] = "Medication not found.";
    header("Location: medications.php");
    exit();
}

$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $medicine_name = $conn->real_escape_string($_POST['medicine_name']);
    $dosage = $conn->real_escape_string($_POST['dosage']);
    $reminder_time = $conn->real_escape_string($_POST['reminder_time']);
    $email = $conn->real_escape_string($_POST['email']);

    $update_sql = "UPDATE medications 
                   SET medicine_name='$medicine_name', dosage='$dosage', reminder_time='$reminder_time', email='$email'
                   WHERE id=$id";

    if ($conn->query($update_sql)) {
        $_SESSION['success_msg'] = "Medication updated successfully.";
        header("Location: medications.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "Error updating medication.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medication</title>
    <link rel="stylesheet" href="css/edit_medication.css">
</head>
<body class="medications-body">

    <div class="container">
        <h2>Edit Medication</h2>

        <?php if (!empty($_SESSION['error_msg'])) { ?>
            <p class="error-msg"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></p>
        <?php } ?>

        <form method="POST">
            <label for="medicine_name">Medicine Name:</label>
            <input type="text" id="medicine_name" name="medicine_name" required value="<?php echo htmlspecialchars($row['medicine_name']); ?>">

            <label for="dosage">Dosage:</label>
            <input type="text" id="dosage" name="dosage" required value="<?php echo htmlspecialchars($row['dosage']); ?>">

            <label for="reminder_time">Reminder Time:</label>
            <input type="time" id="reminder_time" name="reminder_time" required value="<?php echo htmlspecialchars($row['reminder_time']); ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($row['email']); ?>">

            <button type="submit" class="edit-submit-btn">Update Medication</button>
        </form>

        <br>
        <a href="medications.php" class="back-btn">← Back to Medications</a>
    </div>

</body>
</html>

<?php $conn->close(); ?>
