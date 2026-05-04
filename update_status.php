<?php
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['form_status'])) {
    $userId = $_POST['user_id'];
    $newStatus = $_POST['form_status'];

    // Fetch user email and name from the database
    $stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $fullName = $user['full_name'];
        $email = $user['email'];

        // Update user status in the database
        $updateStmt = $conn->prepare("UPDATE users SET form_status = ? WHERE id = ?");
        $updateStmt->bind_param("si", $newStatus, $userId);

        if ($updateStmt->execute()) {
            // Send status update email
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
                $mail->SMTPAuth = true;
                $mail->Username = 'chetansonawane2006@gmail.com'; // Replace with your SMTP username
                $mail->Password = 'rkdwbtcyemddosuf'; // Replace with your SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Recipients
                $mail->setFrom('chetansonawane2006@gmail.com', 'acon'); // Replace with your sender details
                $mail->addAddress($email, $fullName);

                // Email Content
                $mail->isHTML(true);
                $mail->Subject = "Account Status Update";
                $mail->Body = "
                    <h1>Account Status Updated</h1>
                    <p>Dear $fullName,</p>
                    <p>Your account status has been updated to: <strong>$newStatus</strong>.</p>
                    <p>If you have any questions, please contact our support team.</p>
                    <p>Regards,<br>Your App Team</p>
                ";

                // Send the email
                $mail->send();
                echo "<script>alert('Status updated and email sent successfully.'); window.location.href='admin_panel.php';</script>";
            } catch (Exception $e) {
                error_log("Mailer Error: " . $mail->ErrorInfo);
                echo "<script>alert('Status updated but failed to send email.'); window.location.href='admin_panel.php';</script>";
            }
        } else {
            echo "<script>alert('Failed to update status.'); window.location.href='admin_panel.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.location.href='admin_panel.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
}
?>
