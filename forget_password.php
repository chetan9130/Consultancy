<?php
session_start();
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Handle forgot password form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    // Check if the email exists in the database
    $stmt = $conn->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($admin_id, $full_name);
        $stmt->fetch();

        // Generate a unique token
        $token = bin2hex(random_bytes(32));
        $expires_at = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // Store the token in the database
        $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?) 
                                ON DUPLICATE KEY UPDATE token = ?, expires_at = ?");
        $stmt->bind_param("issss", $admin_id, $token, $expires_at, $token, $expires_at);
        $stmt->execute();

        // Configure PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP server configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'chetansonawane2006@gmail.com'; // SMTP username
            $mail->Password = 'rkdwbtcyemddosuf'; // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            // Email settings
            $mail->setFrom('chetansonawane2006@gmail.com', 'Aaradhya Consultancy');
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $reset_link = "http://aaradhyaconsultancy.in/admin_reset_password.php?token=$token";
            $mail->Body = "
                <p>Hello $full_name,</p>
                <p>Click the link below to reset your password:</p>
                <a href='$reset_link'>$reset_link</a>
                <p>This link is valid for 1 hour.</p>
            ";

            if ($mail->send()) {
                $success = "";
                echo "<script>alert('A password reset link has been sent to your email.'); window.location.href='login.php';</script>";
                exit(); // Ensure script stops executing after redirection
            } else {
                $error = "Failed to send email. Please try again.";
            }
            
        } catch (Exception $e) {
            $error = "Failed to send email. Error: " . $mail->ErrorInfo;
        }
    } else {
        $error = "No account found with that email address.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(135deg,rgb(182, 122, 247), #2575fc);
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        h2 {
            margin-bottom: 10px;
            color: #fff;
            font-size: 20px;
            font-weight: bold;
        }

        p {
            color: #ddd;
            font-size: 14px;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: none;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.2);
            outline: none;
            font-size: 14px;
            color: #fff;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn {
            width: 100%;
            background:rgb(195, 0, 255);
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #7a1bd1;
        }

        .links {
            margin-top: 15px;
            font-size: 14px;
        }

        .links a {
            color: #ffdf00;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
      
        <form action="forget_password.php" method="POST">
            <div class="form-group">
            <input type="email" name="email" placeholder="Enter your email" required>
          
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <div class="links">
            <p>Remembered? <a href="login.html">Login Now</a></p>
        </div>
    </div>
</body>
</html>
