<?php
require 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$admin_name = $_SESSION['admin_name'];

$searchTerm = '';

if (isset($_POST['search'])) {
    $searchTerm = trim($_POST['search']);
}

$sql = "SELECT id, full_name, email, time_created, membership_end_date, form_status FROM users WHERE full_name LIKE ? OR email LIKE ? OR id LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%" . $searchTerm . "%";
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$user_result = $stmt->get_result();

$notif_stmt = $conn->prepare("SELECT id, message, created_at FROM notifications WHERE status = 'unread'");
$notif_stmt->execute();
$notif_result = $notif_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .admin-header {
            background: #333;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }

        .admin-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-start;
            gap: 10px;
        }

        .search-box input[type="text"] {
            padding: 8px;
            width: 250px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-btn {
            padding: 8px 16px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .notifications, .user-management {
            margin-top: 20px;
        }

        .notifications h2, .user-management h2 {
            margin-bottom: 15px;
            color: #333;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li .time {
            font-size: 0.85rem;
            color: #777;
        }

        ul li .mark-read-btn {
            background: #28a745;
            color: #fff;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background: #333;
            color: #fff;
        }

        table th, table td {
            text-align: left;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table tbody tr:nth-child(odd) {
            background: #f9f9f9;
        }

        table tbody tr:nth-child(even) {
            background: #fff;
        }

        .abtn {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn {
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    color: white;
    font-size: 14px;
    display: inline-block;
    width: 70px; /* Set fixed width for consistency */
    text-align: center;
    margin-bottom: 5px; /* Add spacing between the buttons */
}

        .view-btn {
            background: #007bff;
            color: #fff;
           
        }
        .add-btn {
            background: #007bff;
            color: #fff;
            font-size:24px;
            
        }
        .send-btn {
            background: #007bff;
            color: #fff;
            
            
        }

        .edit-btn {
            background: #ffc107;
            color: #fff;
        }

        .delete-btn {
            background: #dc3545;
            color: #fff;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            background: #dc3545;
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
        }

        select {
            padding: 6px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        #searchBar {
    width: 100%; /* Full width */
    max-width: 250px; /* Optional: Limit the maximum width */
    padding: 10px 15px; /* Add some padding for a better look */
    font-size: 16px; /* Make the text easily readable */
    border: 1px solid #ccc; /* Add a light border */
    border-radius: 15px; /* Round the corners */
    outline: none; /* Remove the default focus outline */
    box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.1); /* Add an inset shadow for depth */
    transition: border-color 0.3s, box-shadow 0.3s; /* Smooth transition for interactions */
    margin-bottom: 15px; /* Add space below the input */
}

#searchBar:focus {
    border-color: #007bff; /* Highlight border when focused */
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.5); /* Add a glow effect */
}

#searchBar::placeholder {
    color: #aaa; /* Light gray placeholder text */
    font-style: italic; /* Italicize placeholder for distinction */
}

    </style>
</head>
<body>
    
    <header>
        <nav>
            <ul class="nav-list">
                <li><a href="admin_dashboard.php">Home</a></li>
                <li><a href="admin_panel.php" class="active">Users</a></li>
                <li><a href="admin_message.php">Messages</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="admin-container">
        <h1 style="text-align:center; font-size :48px;">Admin Panel</h1>
       
               <div class="notifications">
            <h2>Notifications</h2>
            <?php if ($notif_result->num_rows > 0): ?>
                <ul>
                    <?php while ($notif = $notif_result->fetch_assoc()): ?>
                        <li>
                            <?php echo htmlspecialchars($notif['message']); ?>
                            <span class="time"><?php echo htmlspecialchars($notif['created_at']); ?></span>
                            <form action="mark_notification_read.php" method="POST" style="display:inline;">
                                <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                <button type="submit" class="mark-read-btn">Mark as Read</button>
                            </form>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>No new notifications</p>
            <?php endif; ?>
        </div>

        <div class="user-management">
            <!-- Search Bar -->
    <input type="text" id="searchBar" placeholder="Search by id,name or email" onkeyup="filterTable()" />
    <h2>Manage Users</h2>

    <a href="user_admin.php " class="abtn add-btn">Add User</a>
    <a href="admin_check.php " class="abtn add-btn">Add Admin</a>
    <a href="upload_excel.php " class="abtn add-btn">Add Sheet</a>
    <a href="exceldata.php " class="abtn add-btn">View Data</a>


    <table id="userTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Membership Start</th>
                <th>Membership End</th>
                <th>Status</th>
                <th>Actions</th>
                <th>Approval</th>
                <th>Send Document</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $user_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['time_created']); ?></td>
                    <td><?php echo htmlspecialchars($row['membership_end_date']); ?></td>
                    <td><?php echo (strtotime($row['membership_end_date']) > time()) ? 'Active' : 'Expired'; ?></td>
                    <td class="action-buttons">
                        <a href="view_user.php?id=<?php echo $row['id']; ?>" class="btn view-btn">View</a>
                        <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn edit-btn">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>

                    <td>
    <!-- Form for changing status -->
    <form action="update_status.php" method="POST" style="display:inline;" class="status-form">
        <select name="form_status" onchange="this.form.submit()">
            <option value="Submitted" <?php echo ($row['form_status'] == 'Submitted') ? 'selected' : ''; ?>>Submitted</option>
            <option value="Review" <?php echo ($row['form_status'] == 'Review') ? 'selected' : ''; ?>>Review</option>
            <option value="Accepted" <?php echo ($row['form_status'] == 'Accepted') ? 'selected' : ''; ?>>Accepted</option>
            <option value="Rejected" <?php echo ($row['form_status'] == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
        </select>
        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
    </form>
    <td>
                <!-- Send Document Form -->
                <form action="send_doc.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
    <input type="file" name="document" required>
    <input type="date" name="expiry_date" required>
    <button type="submit" class="btn send-btn">Send</button>
</form>
            </td>
    <!-- Display current status
    <span class="current-status">
        <strong>Status:</strong> //<?php //echo $row['form_status']; ?>
    </span> -->
</td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
    function filterTable() {
        const searchInput = document.getElementById('searchBar').value.toLowerCase();
        const table = document.getElementById('userTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let match = false;

            for (let j = 0; j < cells.length; j++) {
                if (cells[j] && cells[j].innerText.toLowerCase().includes(searchInput)) {
                    match = true;
                    break;
                }
            }

            rows[i].style.display = match ? '' : 'none';
        }
    }
</script>



        <a href="admin_logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
