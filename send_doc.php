<?php
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = $_POST['user_id'];
    $document = $_FILES['document'];
    $expiryDate = $_POST['expiry_date']; // Capture expiry date from form

    // Validate and move the uploaded file
    if ($document['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $documentName = basename($document['name']);
        $uploadPath = $uploadDir . $documentName;

        if (move_uploaded_file($document['tmp_name'], $uploadPath)) {
            // Save document details in the `user_documents` table with expiry date
            $insertStmt = $conn->prepare("INSERT INTO user_documents (user_id, document_name, document_path, expiry_date) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("isss", $userId, $documentName, $uploadPath, $expiryDate);

            if ($insertStmt->execute()) {
                // Fetch user details from the database
                $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();

                if ($user) {
                    $to = $user['email'];
                    $subject = "Your Requested Document";

                    // Initialize PHPMailer
                    $mail = new PHPMailer(true);

                    try {
                        // Server settings
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'chetansonawane2006@gmail.com';
                        $mail->Password = 'rkdwbtcyemddosuf';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;

                        // Recipients
                        $mail->setFrom('chetansonawane2006@gmail.com', 'Aaradhya Consultancy');
                        $mail->addAddress($to);

                        // Attachments
                        $mail->addAttachment($uploadPath);

                        // Content
                        $mail->isHTML(true);
                        $mail->Subject = $subject;
                        $mail->Body = "Dear User,<br><br>Please find the requested document attached.<br><br>
                        <strong>Expiry Date:</strong> $expiryDate <br><br>
                        Best regards,<br>Admin Team";

                        // Send email
                        $mail->send();
                        echo "<script>alert('Document sent and added to the user profile successfully.'); window.location.href='admin_panel.php';</script>";
                    } catch (Exception $e) {
                        echo "<script>alert('Email could not be sent. Document added to the profile.'); window.location.href='admin_panel.php';</script>";
                    }
                }
            } else {
                echo "<script>alert('Failed to save document details in the database.'); window.location.href='admin_panel.php';</script>";
            }
        } else {
            echo "Error uploading the file.";
        }
    } else {
        echo "Error in file upload.";
    }
}
?>
