<?php
require 'config.php'; // Include the database connection
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        // Check if the user exists and fetch approval status
        $stmt = $conn->prepare("SELECT id, pass, form_status FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashed_password, $status);
            $stmt->fetch();

            // Check if the user's status is "Accepted"
            if ($status !== 'Accepted') {
                echo "<script>alert('Your account has not been approved yet. Please contact the administrator.') ;</script>";
                $stmt->close();
                exit;
            }

            // Verify the password
            if (password_verify($password, $hashed_password)) {
                // Update user status in the database
                $update_status = $conn->prepare("UPDATE users SET is_logged_in = 1, last_login_time = NOW() WHERE id = ?");
                $update_status->bind_param("i", $id);
                $update_status->execute();

                // Generate OTP
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['user_id'] = $id;

                // Send OTP via email
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
                    $mail->SMTPAuth = true;
                    $mail->Username = 'chetansonawane2006@gmail.com'; // SMTP username
                    $mail->Password = 'rkdwbtcyemddosuf'; // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;

                    // Recipient
                    $mail->setFrom('chetansonawane2006@gmail.com', 'Aaradhya Consultancy');
                    $mail->addAddress($email);

                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = 'Your OTP for Login';
                    $mail->Body = "Your OTP is <b>$otp</b>. Please do not share this with anyone.";

                    $mail->send();
                    echo "<script>alert('OTP sent to your email'); window.location.href='otp_verification.php';</script>";
                } catch (Exception $e) {
                    echo "<script>alert('Could not send OTP. Please try again.');</script>";
                }
            } else {
                echo "<script>alert('Incorrect password');</script>";
            }
        } else {
            echo "<script>alert('No user found with this email');</script>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aaradhya Consultancy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Import Google Font */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Body Background */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(135deg,rgb(182, 122, 247), #2575fc);
        }

        /* Login Box */
        .login-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            width: 350px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        h2 {
            font-size: 22px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 5px;
        }

        h2 span {
            color: #f0f0f0;
            font-weight: bold;
        }

        p {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 20px;
        }

        /* Input Fields */
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        input::placeholder {
            color: #ddd;
        }

        /* Login Button */
        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #6a11cb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #5013c6;
            transform: scale(1.05);
        }

        /* Options */
        .options {
            margin-top: 10px;
        }

        .options a {
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .options a:hover {
            color: #ffeb3b;
        }

        .options p {
            font-size: 14px;
            margin-top: 5px;
        }

        .options p a {
            font-weight: bold;
            color: #ffeb3b;
        }

        .options p a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 400px) {
            .login-box {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Welcome To <span>Aaradhya Consultancy</span></h2>
        <p>Login to your account</p>
        <form action="" method="POST">
            <input type="email" name="email" class="email" placeholder="Enter your email" required>
            <input type="password" name="password" class="password" placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>
        <div class="options">
            <a href="forget_password.php">Forgot Password?</a>
            <p>Not a member? <a href="register.php">Signup Now</a></p>
        </div>
    </div>

</body>
</html>
