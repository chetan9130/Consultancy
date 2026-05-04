<?php 
// Start the session
session_start();

// Include the database connection file
require 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must log in first!'); window.location.href='login.php';</script>";
    exit; // Stop the script if not logged in
}

$user_id = $_SESSION['user_id']; // Retrieve the user ID from the session

// Fetch user details from the database
$stmt = $conn->prepare("SELECT photo, full_name, phone, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($photo, $full_name, $phone, $email);
$stmt->fetch();
$stmt->close();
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
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            width: 300px;
            text-align: center;
            transition: transform 0.3s ease;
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
        }

        .contact-section {
            padding: 50px;
            text-align: center;
        }

        .contact-section h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .contact-info {
            margin-bottom: 20px;
        }

        .contact-info p {
            font-size: 18px;
            margin: 5px 0;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .contact-form input,
        .contact-form textarea {
            width: 80%;
            max-width: 500px;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }

        .contact-form button {
            padding: 10px 20px;
            background: #6a11cb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .contact-form button:hover {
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
            <div class="profile">
            <?php 
        $photo_path = "uploads/" . htmlspecialchars($photo);
        if (file_exists($photo_path)): ?>
                <img src="<?php echo $photo_path; ?>" alt="User Photo">

                <?php else: ?>
            <p>No photo uploaded or file not found.</p>
        <?php endif; ?>
                <span> <a href="profile.php" style="text-decoration: none;">    
            <p ><?php echo htmlspecialchars($full_name); ?></p>
        </a></span>
            </div>
        </div>
        </div>
    </header>
    

    <section id="contact" class="contact-section">
        <h1>Contact Us</h1>
        <p>If you have any questions or need further information, please feel free to contact us.</p>
        <div class="contact-info">
            <p><strong>Address:</strong> PLOT.NO.14,BHAVSAR COLONY
JAMNAGIRI ROAD
DHULE, Maharashtra, 424001
India</p>
            <p><strong>Phone:</strong> +91-7588733544</p>
            <p><strong>Email:</strong> info@aaradhya.com</p>
        </div>
        <form action="submit_form.php" method="POST">
            <div class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required value="<?php echo htmlspecialchars($full_name); ?>">
                <input type="email" name="email" placeholder="Your Email" required value="<?php echo htmlspecialchars($email); ?>">
                <input type="tel" name="phone" placeholder="Your Phone Number" required value="<?php echo htmlspecialchars($phone); ?>">
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </div>
        </form>
    </section>
    
    <footer>
        <p>&copy; 2025 Aaradhya Consultancy. All Rights Reserved.</p>
    </footer>
</body>
</html>