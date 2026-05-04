<?php
session_start();
require 'config.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Update the user's is_logged_in status in the database
    $stmt = $conn->prepare("UPDATE users SET is_logged_in = 0 WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    // Destroy the session
    session_unset();
    session_destroy();
}

// Redirect to the login page
echo "<script>alert('You have been logged out.'); window.location.href='login.php';</script>";
exit;
?>
