<?php
require 'config.php'; // Include database connection
session_start();

// Check if the request method is POST and required fields are set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_id']) && isset($_POST['status'])) {
    $form_id = intval($_POST['form_id']); // Sanitize the form ID
    $status = htmlspecialchars($_POST['status']); // Sanitize the status input

    // Update the status in the database
    $stmt = $conn->prepare("UPDATE forms SET status = ? WHERE form_id = ?");
    $stmt->bind_param("si", $status, $form_id);

    if ($stmt->execute()) {
        // Redirect to the admin dashboard with success message
        echo "<script>alert('Form status updated successfully'); window.location.href='admin_dashboard.php';</script>";
    } else {
        // Redirect to the admin dashboard with error message
        echo "<script>alert('Error updating form status: " . $stmt->error . "'); window.location.href='admin_dashboard.php';</script>";
    }

    $stmt->close();
} else {
    // Redirect to the admin dashboard if invalid access
    echo "<script>alert('Invalid request'); window.location.href='admin_dashboard.php';</script>";
}

$conn->close(); // Close the database connection
?>
