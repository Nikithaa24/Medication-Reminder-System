<?php
include 'db_connect.php';
require 'vendor/autoload.php'; // Ensure PHPMailer is installed

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

date_default_timezone_set('Asia/Kolkata'); // Set your timezone

// Get current time
$current_time = date("H:i"); 
echo "Current Time: " . $current_time . "<br>";

// Fetch all medications (just for debugging)
$sql = "SELECT * FROM medications";
$result = $conn->query($sql);

if ($result === false) {
    die("Error fetching medications: " . $conn->error);
}

echo "Reminder Times in DB:<br>";
while ($row = $result->fetch_assoc()) {
    $formatted_time = date('H:i', strtotime($row['reminder_time']));
    echo "ID: " . $row['id'] . " | Time: " . $row['reminder_time'] . " | Formatted: " . $formatted_time . "<br>";
}

// Reset pointer to start from first row again
mysqli_data_seek($result, 0);

$reminders_found = false;

while ($row = $result->fetch_assoc()) {
    $formatted_time = date('H:i', strtotime($row['reminder_time']));
    
    // Compare the time in PHP rather than SQL
    if ($formatted_time == $current_time) {
        $reminders_found = true;

        $medicine_name = $row['medicine_name'];
        $dosage = $row['dosage'];
        $to_email = $row['email']; // Email from database

        // Send email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'myprojectmrs@gmail.com';
            $mail->Password = getenv('EMAIL_APP_PASSWORD'); // Set this in your environment
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('myprojectmrs@gmail.com', 'Medication Reminder');
            $mail->addAddress($to_email); // Recipient
            $mail->Subject = "Time to take your medicine!";
            $mail->Body = "Hi, this is a reminder to take your medicine: $medicine_name\nDosage: $dosage";

            $mail->send();
            echo "Reminder email sent to $to_email for $medicine_name at $current_time<br>";
        } catch (Exception $e) {
            echo "Email could not be sent to $to_email. Error: {$mail->ErrorInfo}<br>";
        }
    }
}

if (!$reminders_found) {
    echo "No reminders due at this time.<br>";
}
?>
 