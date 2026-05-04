<?php 
// Start the session
session_start();

// Include the database connection file
require 'config.php';
$is_logged_in = isset($_SESSION['user_id']);
// Check if the user is logged in
$user_logged_in = isset($_SESSION['user_id']);
if ($user_logged_in) {
    $user_id = $_SESSION['user_id']; // Retrieve the user ID from the session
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
    <title>Services | Aaradhya Consultancy</title>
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

        .services-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px;
            text-align: center;
        }

        .services-container h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .services-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.service-card {
    width: 300px; /* Set a fixed width */
    height: 350px; /* Set a fixed height */
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    text-align: center;
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
}

.service-card:hover {
    transform: scale(1.05);
}

.service-card img {
    width: 100px;
    height: auto;
    margin-bottom: 10px;
}

.service-card h3 {
    font-size: 22px;
    margin-bottom: 10px;
}

.service-card p {
    font-size: 16px;
    line-height: 1.5;
    flex-grow: 1; /* Allows text to expand evenly */
}

.service-link {
    text-decoration: none;
    color: white;
    background: #ffeb3b;
    padding: 8px 12px;
    border-radius: 8px;
    font-weight: bold;
    transition: background 0.3s ease;
}

.service-link:hover {
    background: #fdd835;
}

        footer {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            text-align: center;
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
            <?php if ($user_logged_in): ?>
            <div class="profile">
                <?php 
                $photo_path = "uploads/" . htmlspecialchars($photo);
                if (file_exists($photo_path)): ?>
                    <img src="<?php echo $photo_path; ?>" alt="User Photo">
                <?php else: ?>
                    <p>No photo uploaded or file not found.</p>
                <?php endif; ?>
                <span>
                    <a href="profile.php" style="text-decoration: none;">    
                        <p><?php echo htmlspecialchars($full_name); ?></p>
                    </a>
                </span>
            </div>
            <?php else: ?>
                <a href="login.php" style="text-decoration: none; color: #fff;">Login</a>
            <?php endif; ?>
        </div>
    </header>
    
    <section class="services-container">
    <h1>Our Services</h1>
    <div class="services-grid">
        <div class="service-card">
            <img src="images/fda.png" alt="FDA" class="service-icon">
            <h3>Food and Drug Administration (FDA)</h3>
            <p>Assistance with FDA registrations and compliance.</p>
            <?php if ($is_logged_in): ?>
                <a href="drug.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/reduction.png" alt="Pollution Control" class="service-icon">
            <h3>Maharashtra Pollution Control Board</h3>
            <p>Guidance on pollution control clearances and compliance.</p>
            <?php if ($is_logged_in): ?>
                <a href="mpcb.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/qr-code.png" alt="Barcode" class="service-icon">
            <h3>Barcodes</h3>
            <p>Registration and management of product barcodes.</p>
            <?php if ($is_logged_in): ?>
                <a href="barcode.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/trademark.png" alt="Trademarks" class="service-icon">
            <h3>Trademarks & Logo</h3>
            <p>Trademark registration and logo protection assistance.</p>
            <?php if ($is_logged_in): ?>
                <a href="trademark.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/cooperation.png" alt="Partnership Registration" class="service-icon">
            <h3>Registration of Firm (Partnership)</h3>
            <p>Helping with partnership registration procedures.</p>
            <?php if ($is_logged_in): ?>
                <a href="partnership.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/receptionist.png" alt="Nursing Home Registration" class="service-icon">
            <h3>Bombay Nursing Home Registration</h3>
            <p>Guidance for nursing home registrations.</p>
            <?php if ($is_logged_in): ?>
                <a href="nursing.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/cooperation.png" alt="Company Registration" class="service-icon">
            <h3>Company Registration</h3>
            <p>Support with the registration of new companies.</p>
            <?php if ($is_logged_in): ?>
                <a href="company.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/license.png" alt="Leave and License Agreement" class="service-icon">
            <h3>Leave and License Agreement</h3>
            <p>Drafting and registration of leave and license agreements.</p>
            <?php if ($is_logged_in): ?>
                <a href="leave.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/document.png" alt="GST" class="service-icon">
            <h3>GST</h3>
            <p>GST registration and filing assistance.</p>
            <?php if ($is_logged_in): ?>
                <a href="gst.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/shop.png" alt="Shop Act" class="service-icon">
            <h3>Shop Act</h3>
            <p>Assistance with Shop Act registration.</p>
            <?php if ($is_logged_in): ?>
                <a href="shopact.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

        <div class="service-card">
            <img src="images/enterprise.png" alt="Udyam (MSME)" class="service-icon">
            <h3>Udyam (MSME)</h3>
            <p>MSME registration support.</p>
            <?php if ($is_logged_in): ?>
                <a href="udhyam.php" class="service-link">Learn More</a>
            <?php else: ?>
                <p><a href="login.php" style="color: red; text-decoration: underline;">Login to Access</a></p>
            <?php endif; ?>
        </div>

    </div>
</section>  <footer>
        <p>&copy; 2025 Aaradhya Consultancy. All Rights Reserved.</p>
    </footer>
</body>
</html>
