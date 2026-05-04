<?php
// Start the session
session_start();

// Include the database connection file
require 'config.php';

// Check if the user is logged in
$user_logged_in = isset($_SESSION['user_id']);
$photo = '';
$full_name = '';

if ($user_logged_in) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT photo, full_name FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($photo, $full_name);
    $stmt->fetch();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Aaradhya Consultancy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('images/bg.jpg') no-repeat center center/cover;
            color: #fff;
            text-align: center;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #ffeb3b;
        }

        .profile {
            display: flex;
            align-items: center;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .hero {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .hero h1 {
            font-size: 32px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
            margin: 10px 0 20px;
        }

        .btn {
            padding: 12px 24px;
            background: #6a11cb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #5013c6;
            transform: scale(1.05);
        }

        footer {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">Aaradhya Consultancy</div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="view_submission.php">View Form</a></li>
                </ul>
            </nav>
            <div class="profile">
                <?php if ($user_logged_in): ?>
                    <img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="User Photo">
                    <span> <a href="profile.php" style="text-decoration: none;">    
                        <p><?php echo htmlspecialchars($full_name); ?></p>
                    </a></span>
                <?php else: ?>
                    <a href="login.php" style="text-decoration: none; color: #fff;">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <section class="hero">
        <h1>Your Trusted Partner In Regulatory Compliance</h1>
        <p>Comprehensive consultancy services across various districts in India since 2016.</p>
        <a href="#services" class="btn">Learn More</a>
    </section>
    
    
    <footer>
        <p>&copy; 2025 Aaradhya Consultancy. All Rights Reserved.</p>
    </footer>
</body>
</html>
