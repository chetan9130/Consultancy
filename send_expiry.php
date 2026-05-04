<?php
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Define the reminder intervals
$reminderDays = [15, 10, 5, 2, 0]; // 0 means the expiration date itself
$today = date('Y-m-d');

// Loop through each reminder interval
foreach ($reminderDays as $daysBefore) {
    $reminderDate = date('Y-m-d', strtotime("+$daysBefore days"));

    // Fetch users whose documents expire on the calculated date
    $query = "SELECT ud.user_id, ud.document_name, ud.expiry_date, u.email 
              FROM user_documents ud
              JOIN users u ON ud.user_id = u.id
              WHERE ud.expiry_date = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $reminderDate);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $to = $row['email'];
        $documentName = $row['document_name'];
        $expiryDate = $row['expiry_date'];

        // Set the subject based on days left
        if ($daysBefore > 0) {
            $subject = "Reminder: Your document ($documentName) will expire in $daysBefore days";
            $body = "Dear User,<br><br>Your document <strong>$documentName</strong> is set to expire on <strong>$expiryDate</strong>. 
                     Please renew it before expiry.<br><br>Best regards,<br>Admin Team";
        } else {
            $subject = "Alert: Your document ($documentName) has expired!";
            $body = "Dear User,<br><br>Your document <strong>$documentName</strong> has expired on <strong>$expiryDate</strong>. 
                     Please take the necessary action.<br><br>Best regards,<br>Admin Team";
        }

        // Initialize PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'chetansonawane2006@gmail.com';
            $mail->Password = 'rkdwbtcyemddosuf'; // Use an app password instead of a plain password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Recipients
            $mail->setFrom('chetansonawane2006@gmail.com', 'Aaradhya Consultancy');
            $mail->addAddress($to);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            // Send email
            $mail->send();
            echo "Reminder sent to $to for document: $documentName (Expires on: $expiryDate)<br>";
        } catch (Exception $e) {
            echo "Email could not be sent to $to. Error: {$mail->ErrorInfo}<br>";
        }
    }
}
?>
