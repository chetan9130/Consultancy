<?php
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // PHPMailer (if installed via Composer)

// Function to send email
function sendEmailReminder($email, $name, $document, $expiry_date, $days_left) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'chetansonawane2006@gmail.com'; // Replace with your SMTP username
        $mail->Password = 'rkdwbtcyemddosuf'; // Replace with your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('chetansonawane2006@gmail.com', 'acon'); // Replace with your sender details
        $mail->addAddress($email);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "Reminder: Your document '$document' expires in $days_left days!";
        $mail->Body = "
            <p>Dear $name,</p>
            <p>Your document <b>'$document'</b> is expiring on <b>$expiry_date</b>.</p>
            <p>Please renew it as soon as possible.</p>
            <p>Best Regards,<br>Admin</p>
        ";

        $mail->send();
        return "Email sent to $email (Expiry: $expiry_date)";
    } catch (Exception $e) {
        return "Email sending failed to $email: {$mail->ErrorInfo}";
    }
}

// Send reminders when the page loads
$email_results = [];
$days_list = [15, 10, 5, 0];
foreach ($days_list as $days) {
    $sql = "SELECT * FROM user_uploaded_documents WHERE DATEDIFF(expiry_date, CURDATE()) = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $days);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $email_results[] = sendEmailReminder(
            $row['email'],
            $row['name'],
            $row['document_name'],
            $row['expiry_date'],
            $days
        );
    }
}

// Fetch all uploaded documents for display
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
$sql = "SELECT * FROM user_uploaded_documents 
        WHERE name LIKE ? OR licence_no LIKE ? OR contact_details LIKE ?";
$stmt = $conn->prepare($sql);
$searchParam = "%$search%";
$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Documents</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        .search-container {
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 300px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #28a745;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .email-results {
            margin-top: 20px;
            padding: 10px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <h2>Uploaded Documents</h2>

    <div class="search-container">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Search by Name, Licence No, or Contact No" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Name</th>
            <th>Document Name</th>
            <th>Licence No</th>
            <th>Expiry Date</th>
            <th>Contact Details</th>
            <th>Email</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['document_name']); ?></td>
            <td><?php echo htmlspecialchars($row['licence_no']); ?></td>
            <td><?php echo htmlspecialchars($row['expiry_date']); ?></td>
            <td><?php echo htmlspecialchars($row['contact_details']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <?php if (!empty($email_results)) { ?>
    <div class="email-results">
        <h3>Email Reminders Sent:</h3>
        <ul>
            <?php foreach ($email_results as $msg) { ?>
                <li><?php echo $msg; ?></li>
            <?php } ?>
        </ul>
    </div>
    <?php } ?>
</body>
</html>
