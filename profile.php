<?php
// Start the session
session_start();

// Include the database connection file
require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must log in first!'); window.location.href='login.php';</script>";
    exit;
}

// Fetch user information from the database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT photo, full_name, email, time_created, membership_end_date, form_status FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($photo, $full_name, $email, $time_created, $membership_end_date, $form_status);
$stmt->fetch();
$stmt->close();

// Handle membership renewal
if (isset($_POST['renew_membership'])) {
    // Check if the payment is successful (for simplicity, we're simulating payment here)
    // You would typically process payment with a gateway (e.g., Razorpay, Paytm, etc.)
    $payment_success = true; // Change to actual payment processing code

    if ($payment_success) {
        // Add 6 months to the current membership_end_date
        $new_end_date = new DateTime($membership_end_date);
        $new_end_date->modify('+6 months');
        $new_end_date_str = $new_end_date->format('Y-m-d');

        // Update the membership_end_date in the database
        $update_stmt = $conn->prepare("UPDATE users SET membership_end_date = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_end_date_str, $user_id);
        if ($update_stmt->execute()) {
            echo "<script>alert('Your membership has been renewed!'); window.location.href='profile.php';</script>";
        } else {
            echo "<script>alert('Error renewing membership. Please try again.');</script>";
        }
        $update_stmt->close();
    } else {
        echo "<script>alert('Payment failed. Please try again.');</script>";
    }
}

// Calculate remaining days and membership status
if ($membership_end_date) {
    $current_date = new DateTime();
    $end_date = new DateTime($membership_end_date);
    $remaining_days = $current_date->diff($end_date)->days;

    if ($current_date > $end_date) {
        $status = "Membership Expired";
    } else {
        $status = "Membership Active";
    }
} else {
    $remaining_days = "N/A";
    $status = "No membership data available";
}

// Send email notifications to users with memberships expiring in 15, 5, or 1 day
function sendMembershipExpirationReminder($email, $full_name, $days_remaining, $membership_end_date) {
    // Set up PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
                    $mail->SMTPAuth = true;
                    $mail->Username = 'chetansonawane2006@gmail.com'; // SMTP username
                    $mail->Password = 'rkdwbtcyemddosuf'; // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;

                    $mail->setFrom('chetansonawane2006@gmail.com', 'Aaradhya Consultancy');
                    
                    $mail->addAddress($email, $full_name);

        $mail->isHTML(true);
        $mail->Subject = 'Membership Expiry Reminder';
        $mail->Body = "
            <p>Dear {$full_name},</p>
            <p>Your membership will expire on {$membership_end_date}.</p>
            <p>You have {$days_remaining} day(s) remaining to renew your membership.</p>
            <p><a href='https://yourwebsite.com/renew'>Click here to renew your membership</a>.</p>
            <p>Best regards,<br>Aaradhya Consultancy</p>
        ";

        $mail->send();
        echo "Email sent to: {$email}<br>";
    } catch (Exception $e) {
        echo "Error sending email to {$email}: {$mail->ErrorInfo}<br>";
    }
}

// Check for users whose membership will expire in 15, 5, or 1 day
if ($membership_end_date) {
    $current_date = new DateTime();
    $end_date = new DateTime($membership_end_date);
    $remaining_days = $current_date->diff($end_date)->days;

    if (in_array($remaining_days, [15, 5, 1])) {
        sendMembershipExpirationReminder($email, $full_name, $remaining_days, $membership_end_date);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Aaradhya Consultancy</title>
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

        .profile-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px;
            text-align: center;
        }

        .profile-card {
            max-width: 700px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        }

        .profile-card img {
            width: 120px;
            height: 120px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .profile-card p {
            margin: 10px 0;
            font-size: 18px;
        }

        .logout-btn {
            padding: 14px 28px;
            background: #6a11cb;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .logout-btn:hover {
            background: #5013c6;
            transform: scale(1.08);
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
    </header>
    
    <section class="profile-container">
        <div class="profile-card">
            <h2>User Profile</h2>
           
            <?php 
        $photo_path = "uploads/" . htmlspecialchars($photo);
        if (file_exists($photo_path)): ?>
            <img src="<?php echo $photo_path; ?>" alt="User Photo" style="width:150px; height:150px; border-radius:50%;">
        <?php else: ?>
            <p>No photo uploaded or file not found.</p>
        <?php endif; ?>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Member Since:</strong> <?php echo htmlspecialchars($time_created); ?></p>
        <p><strong>Form Status:</strong> <?php echo htmlspecialchars($form_status); ?></p>
        
        <section class="membership-status">
            <h2>Your Membership Status</h2>
            <p>Status: <?php echo $status; ?></p>
            <p>Membership Ends On: <?php echo $membership_end_date; ?></p>
            <p>Days Remaining: <?php echo $remaining_days; ?> days</p>

            <?php if ($status == "Membership Expired" || $remaining_days <= 0): ?>
                <!-- Renew Membership Button (Triggering Payment) -->
                <form action="profile.php" method="POST">
                    <button type="submit" name="renew_membership" class="btn">Renew Membership (₹50)</button>
                </form>
            <?php endif; ?>
        </section>
        <div style="display: flex; justify-content: center; align-items: center; width: 100%; margin-right: 10px;">
    <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </section>
</body>
</html>
