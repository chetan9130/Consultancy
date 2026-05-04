<?php
require 'config.php'; // Include the database connection
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to submit this form.'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $user_id = $_SESSION['user_id'];
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contact_submissions (user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $name, $email, $phone, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Your message has been submitted successfully.'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('There was an error submitting your message. Please try again.'); window.location.href='contact.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
