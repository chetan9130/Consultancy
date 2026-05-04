<?php
require 'config.php';
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit;
}


// Fetch data counts for dashboard summary
$users_count_query = "SELECT COUNT(*) AS total_users FROM users";
$active_count_query = "SELECT COUNT(*) AS active_users FROM users where form_status = 'Accepted'";
$messages_count_query = "SELECT COUNT(*) AS total_messages FROM contact_submissions";
$unread_messages_count_query = "SELECT COUNT(*) AS unread_messages FROM contact_submissions WHERE status = 'Pending'";
$unread_messages = $conn->query($unread_messages_count_query)->fetch_assoc()['unread_messages'];


$total_users = $conn->query($users_count_query)->fetch_assoc()['total_users'];
$total_messages = $conn->query($messages_count_query)->fetch_assoc()['total_messages'];
$unread_messages = $conn->query($unread_messages_count_query)->fetch_assoc()['unread_messages'];
$active_user = $conn->query($active_count_query)->fetch_assoc()['active_users'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Aaradhya Consultancy Services</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            justify-content: center;
        }
        h1{
            text-align:center;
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

        main {
            padding: 2rem;
        }

        .dashboard-summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd;
            padding: 1.5rem;
            border-radius: 5px;
            text-align: center;
            width: 30%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .card1 {
            background: #fff;
            border: 1px solid #ddd;
            padding: 1.5rem;
            border-radius: 5px;
            /* text-align: center; */
            width: 97%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }

        .card p {
            font-size: 2rem;
            color: #333;
        }

        .actions {
            margin-top: 2rem;
        }

        .action-cards {
            display: flex;
            justify-content: space-between;
        }

        .action-card {
            background: #fff;
            border: 1px solid #ddd;
            padding: 1.5rem;
            border-radius: 5px;
            text-align: center;
            width: 30%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .action-card h3 {
            margin-bottom: 1rem;
        }

        .action-card p {
            color: #555;
            margin-bottom: 1.5rem;
        }

        .action-card .button {
            text-decoration: none;
            background: #ff6347;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-size: 1rem;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background: #333;
            color: #fff;
        }
        .action-card {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
    width: 300px;
    margin: 20px auto;
}

.action-card h3 {
    font-size: 1.6rem;
    color: #333;
    font-weight: 600;
    margin-bottom: 10px;
}

.action-card p {
    font-size: 1rem;
    color: #777;
    margin-bottom: 20px;
}

.button {
    display: inline-block;
    background-color: #007bff;
    color: #fff;
    padding: 12px 25px;
    font-size: 1rem;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.button:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>
<body>
    <header>
        <nav>
            <ul class="nav-list">
                <li><a href="admin_dashboard.php" class="active">Home</a></li>
                <li><a href="admin_panel.php" >Users</a></li>
                <li><a href="admin_message.php">Messages</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="dashboard">
        <h1 style="text-align: center;">Aaradhya Consultancy Services - Admin Dashboard</h1>

        <div  class="card1">
                <canvas id="dashboardCircleChart" style="max-width: 600px; max-height: 400px; margin: 0 auto; display: block;"></canvas><br>
                </div><br>
                 
                <div class="dashboard-summary">
                <div class="card">
                    <h2>Total Users</h2>
                    <p><?php echo $total_users; ?></p>
                </div>
                <div class="card">
                    <h2>Total Messages</h2>
                    <p><?php echo $total_messages; ?></p>
                </div>
                <div class="card">
                    <h2>Unread Messages</h2>
                    <p><?php echo $unread_messages; ?></p>
                </div>
            </div>

            <section class="actions">
                <h2 style="text-align: center;">Quick Actions</h2>
                <div class="action-cards">
                    <div class="action-card">
                        <h3>View Messages</h3>
                        <p>Check user-submitted messages and notifications.</p>
                        <a href="admin_message.php" class="button">View Messages</a>
                    </div>
                    <div class="action-card">
                        <h3>Manage Users</h3>
                        <p>View and manage registered users.</p>
                        <a href="admin_panel.php" class="button">Manage Users</a>
                    </div>
                    <div class="action-card">
                         <h3>Logged In Users</h3>
                         <p>Logged in users are display.</p>
                        <a href="logged_in.php" class="button">View Logged In Users</a>
</div>

                </div>
               
            </section>
            

        </section>
        <script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('dashboardCircleChart').getContext('2d');

        const data = {
            labels: ['Total Users', 'Total Messages', 'Unread Messages', 'Active Users'],
            datasets: [{
                label: 'Dashboard Statistics',
                data: [
                    <?php echo $total_users; ?>, 
                    <?php echo $total_messages; ?>, 
                    <?php echo $unread_messages; ?>, 
                    <?php echo $active_user; ?>
                ],
                backgroundColor: [
                    'rgba(0, 153, 255, 0.7)', // Color for Total Users
                    'rgb(255, 234, 0)',       // Color for Total Messages
                    'rgba(255, 0, 55, 0.7)',  // Color for Unread Messages
                    'rgba(0, 255, 64, 0.7)'   // Color for Active Users
                ],
                hoverOffset: 4 // Increases the size when hovered
            }]
        };

        const config = {
            type: 'doughnut', // Change to 'pie' if you want a pie chart instead
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top', // Position of the legend (top, left, right, bottom)
                    },
                    title: {
                        display: true,
                        text: 'Dashboard Statistics Overview'
                    }
                }
            }
        };

        new Chart(ctx, config);
    });
</script>


    </main>

    <footer>
        <p>© 2024 Aaradhya Consultancy Services. All Rights Reserved.</p>
    </footer>
</body>
</html>
