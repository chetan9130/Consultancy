<?php
require 'config.php'; // Include database connection
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not authenticated
    exit();
}

$user_id = $_SESSION['user_id'];
// $user_id = $_SESSION['user_id']; // Retrieve the user ID from the session
$stmt = $conn->prepare("SELECT photo, full_name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($photo, $full_name);
$stmt->fetch();
$stmt->close();
// Fetch user data based on session user ID
$stmt = $conn->prepare("SELECT id, photo, full_name, email, phone, birth_date, address_line1, address_line2, gender, country, city, region, postal_code, time_created FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows == 1) {
    $user = $user_result->fetch_assoc();

    // Fetch form submission details for the user
    $submission_query = "
        SELECT 'Drug License' AS form_type, id AS form_id, form_name, submission_date
            FROM drug_license_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Barcode' AS form_type, id AS form_id, 'Barcode Form Submission' AS form_name, submission_date
            FROM barcode_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Trademark' AS form_type, id AS form_id, 'Trademark Submission' AS form_name, submission_date
            FROM trademark_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Shopact' AS form_type, id AS form_id, form_name, submission_date
            FROM shop_act_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'MPCB' AS form_type, id AS form_id, 'MPCB Submission' AS form_name, submission_date
            FROM mpcb_submission WHERE user_id = ?
        UNION ALL
        SELECT 'Company Registration' AS form_type, id AS form_id, 'Company Registration Submission' AS form_name, submission_date
            FROM company_incorporation WHERE user_id = ?
        UNION ALL
        SELECT 'GST Registration' AS form_type, id AS form_id, form_name, submission_date
            FROM gst_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Nursing Registration' AS form_type, id AS form_id, 'Nursing Registration Form' AS form_name, created_at
            FROM nursing_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Partnership Deed Registration' AS form_type, id AS form_id, 'Partnership Form' AS form_name, submission_date
            FROM partnership_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Udhyam Registration' AS form_type, id AS form_id, 'Udhyam Form' AS form_name, submission_date
            FROM udhyam_submissions WHERE user_id = ?
        UNION ALL
        SELECT 'Leave and License Registration' AS form_type, id AS form_id, 'Leave and License' AS form_name, submission_date
            FROM leave_license_submissions WHERE user_id = ?
    ";

    $form_stmt = $conn->prepare($submission_query);
    $form_stmt->bind_param("iiiiiiiiiii", $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id);
    $form_stmt->execute();
    $form_result = $form_stmt->get_result();

    // Fetch documents sent by admin
    $document_query = "SELECT document_name, document_path, uploaded_at FROM user_documents WHERE user_id = ?";
    $document_stmt = $conn->prepare($document_query);
    $document_stmt->bind_param("i", $user_id);
    $document_stmt->execute();
    $document_result = $document_stmt->get_result();
} else {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aaradhya Consultancy</title>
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
            color: #333;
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

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            text-align: left;
        }

        .card h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .card table {
            width: 100%;
            border-collapse: collapse;
        }

        .card table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .card button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #6a11cb;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .card button:hover {
            background: #5013c6;
        }
    </style>
</head>

<body>
    <header>
        <div class="navbar">
            <div class="logo" style="color: white;">Aaradhya Consultancy</div>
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

    
    <section class="container" id="view-form">
        <div class="card" style="width: 100%; max-width: 800px; margin: auto;">
            <div class="card-body">
                <h2 class="card-title text-center">Form Details</h2>
                <h4 class="text-center">Profile Details</h4>
                <table>
            <tr><td>Full Name:</td><td><?php echo htmlspecialchars($user['full_name']); ?></td></tr>
            <tr><td>Email:</td><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
            <tr><td>Phone:</td><td><?php echo htmlspecialchars($user['phone']); ?></td></tr>
            <tr><td>Address:</td><td><?php echo htmlspecialchars($user['address_line1']) . ' ' . htmlspecialchars($user['address_line2']); ?></td></tr>
        </table>

        <!-- Form Submissions -->
        <h2>My Submissions</h2>
        <?php if ($form_result->num_rows > 0): ?>
            <table>
                <tr><th>Form Type</th><th>Form Name</th><th>Submission Date</th><th>View</th></tr>
                <?php while ($row = $form_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['form_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['form_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['submission_date']); ?></td>
                        <td><a href="view_form.php?id=<?php echo $row['form_id']; ?>">View</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No submissions found.</p>
        <?php endif; ?>

        <!-- Documents Sent by Admin -->
        <h2>Documents Sent by Admin</h2>
        <?php if ($document_result->num_rows > 0): ?>
            <table>
                <tr><th>Document Name</th><th>Uploaded At</th><th>Download</th></tr>
                <?php while ($doc = $document_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($doc['document_name']); ?></td>
                        <td><?php echo htmlspecialchars($doc['uploaded_at']); ?></td>
                        <td><a href="<?php echo htmlspecialchars($doc['document_path']); ?>" download>Download</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No documents have been sent.</p>
        <?php endif; ?>

        <button class="print-button" onclick="window.print()">Print Profile</button>
    </div>
            </div>
        </div>
        