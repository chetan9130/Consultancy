<?php
require 'config.php';
session_start();

// Check if a valid notification ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid notification ID.");
}

$notification_id = intval($_GET['id']);

// Fetch notification details using prepared statement
$notification_query = "SELECT * FROM notifications WHERE id = ?";
$stmt = $conn->prepare($notification_query);
$stmt->bind_param("i", $notification_id);
$stmt->execute();
$notification_result = $stmt->get_result();

if ($notification_result->num_rows === 0) {
    die("Notification not found.");
}

$notification = $notification_result->fetch_assoc();

// Mark the notification as read
$update_query = "UPDATE notifications SET status = 1 WHERE id = ?";
$stmt_update = $conn->prepare($update_query);
$stmt_update->bind_param("i", $notification_id);
$stmt_update->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Details - Aaradhya Consultancy Services</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        header {
            background: #333;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }

        main {
            max-width: 800px;
            margin: 2rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        main h1 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .notification-details {
            margin-bottom: 2rem;
        }

        .notification-details p {
            font-size: 1rem;
            color: #555;
            line-height: 1.6;
        }

        .notification-details small {
            display: block;
            margin-top: 1rem;
            color: #999;
            font-size: 0.9rem;
        }

        .back-button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .back-button:hover {
            background: #0056b3;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background: #333;
            color: #fff;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Notification Details</h1>
    </header>

    <main>
        <h1>Notification</h1>
        <div class="notification-details">
            <p><?php echo htmlspecialchars($notification['message']); ?></p>
            <small>Created on: <?php echo htmlspecialchars($notification['created_at']); ?></small>
            <small>Status: <?php echo $notification['status'] ? 'Read' : 'Unread'; ?></small>
        </div>
        <a href="admin_dashboard.php" class="back-button">Back to Dashboard</a>
    </main>

    <footer>
        <p>© 2024 Aaradhya Consultancy Services. All Rights Reserved.</p>
    </footer>
</body>
</html>
