<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

// Check if ID is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convert to integer for security

    // Delete query
    $sql = "DELETE FROM medications WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['success_msg'] = "Medication deleted successfully.";
        } else {
            $_SESSION['error_msg'] = "Error deleting medication.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_msg'] = "Failed to prepare delete statement.";
    }
} else {
    $_SESSION['error_msg'] = "Invalid request.";
}

$conn->close();
header("Location: medications.php"); // Redirect back
exit();
?>
 