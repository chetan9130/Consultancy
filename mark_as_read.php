<?php
require 'config.php';
session_start();

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "UPDATE contact_submissions SET is_read = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Message marked as read.'); window.location.href='admin_messages.php';</script>";
    } else {
        echo "<script>alert('Failed to mark as read.'); window.location.href='admin_messages.php';</script>";
    }
    $stmt->close();
}
?>
