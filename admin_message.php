<?php
require 'config.php';
session_start();

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit;
}
// Handle form submission for checked messages
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checked_messages'])) {
    $checkedIds = $_POST['checked_messages'];
    $placeholders = implode(',', array_fill(0, count($checkedIds), '?'));

    $stmt = $conn->prepare("UPDATE contact_submissions SET status = 'checked' WHERE id IN ($placeholders)");
    $stmt->bind_param(str_repeat('i', count($checkedIds)), ...$checkedIds);
    $stmt->execute();
    $stmt->close();
}

// Handle delete action for checked messages
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message'])) {
    $deleteId = $_POST['delete_message'];

    $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();
}

// Fetch unchecked messages
$sqlUnchecked = "SELECT cs.id, cs.name, cs.email, cs.phone, cs.message, cs.created_at, u.email AS user_email 
                 FROM contact_submissions cs
                 JOIN users u ON cs.user_id = u.id
                 WHERE cs.status = 'Pending'
                 ORDER BY cs.created_at DESC";
$resultUnchecked = $conn->query($sqlUnchecked);

// Fetch checked messages
$sqlChecked = "SELECT cs.id, cs.name, cs.email, cs.phone, cs.message, cs.created_at, u.email AS user_email 
               FROM contact_submissions cs
               JOIN users u ON cs.user_id = u.id
               WHERE cs.status = 'checked'
               ORDER BY cs.created_at DESC";
$resultChecked = $conn->query($sqlChecked);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages - Aaradhya Consultancy Services</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #333;
            color: #fff;
        }

        tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        tr:nth-child(even) {
            background-color: #fff;
        }

        .submit-btn {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
        }

        .delete-btn:hover {
            background-color: #b02a37;
        }
        header {
            background: #333;
            color: #fff;
            padding: 1rem 0;
        }

        header nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        header nav ul li {
            margin: 0 1rem;
        }

        header nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 1.2rem;
        }

        header nav ul li a.active {
            border-bottom: 2px solid #ff6347;
        }
    </style>
</head>
<body>
<header>
        <nav>
            <ul class="nav-list">
                <li><a href="admin_dashboard.php">Home</a></li>
                <li><a href="admin_panel.php" >Users</a></li>
                <li><a href="admin_message.php"class="active">Messages</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <div class="admin-container">
        <h1>Unchecked Messages</h1>
        <form method="POST">
            <?php if ($resultUnchecked->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>ID</th>
                            <th>User Email</th>
                            <th>Contact Name</th>
                            <th>Contact Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $resultUnchecked->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="checked_messages[]" value="<?php echo $row['id']; ?>">
                                </td>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>">
                                        <?php echo htmlspecialchars($row['phone']); ?>
                                    </a>
                                </td>
                                <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <button type="submit" class="submit-btn">Move to Checked</button>
            <?php else: ?>
                <p>No unchecked messages found.</p>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-container">
        <h1>Checked Messages</h1>
        <?php if ($resultChecked->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Email</th>
                        <th>Contact Name</th>
                        <th>Contact Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Submitted At</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $resultChecked->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </a>
                            </td>
                            <td>
                                <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>">
                                    <?php echo htmlspecialchars($row['phone']); ?>
                                </a>
                            </td>
                            <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    <button type="submit" name="delete_message" value="<?php echo $row['id']; ?>" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No checked messages found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
