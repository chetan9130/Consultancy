<?php
require 'config.php'; // Include database connection
session_start();

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Fetch user data based on the provided ID
    $stmt = $conn->prepare("SELECT id, photo, full_name, email, phone, aadhaar, birth_date, address_line1, address_line2, gender, country,
    city, region, postal_code, time_created, sign, payment_ss FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows == 1) {
        $user = $user_result->fetch_assoc();

        // Fetch form submission details from multiple tables
        $submission_query = "
          SELECT 'Drug License' AS form_type, id AS form_id, form_name, submission_date
          FROM drug_license_submissions WHERE user_id = ?
          UNION ALL
          SELECT 'Barcode' AS form_type, id AS form_id, 'Barcode Form Submission ' AS form_name, submission_date
          FROM barcode_submissions WHERE user_id = ?
          UNION ALL
          SELECT 'Trademark' AS form_type, id AS form_id, 'trademark_name' AS form_name, submission_date
          FROM trademark_submissions WHERE user_id = ?
          UNION ALL
          SELECT 'Shopact' AS form_type, id AS form_id, form_name, submission_date
          FROM shop_act_submissions WHERE user_id = ?
          UNION ALL
          SELECT 'MPCB' AS form_type, id AS form_id, 'MPCB' AS form_name, submission_date
          FROM mpcb_submission WHERE user_id = ?
          UNION ALL
          SELECT 'Company Registration' AS form_type, id AS form_id, 'Company_Registration_Submission' AS form_name, submission_date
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
        $document_query = "SELECT document_name, document_path, uploaded_at FROM user_documents WHERE user_id = ?";
    $document_stmt = $conn->prepare($document_query);
    $document_stmt->bind_param("i", $user_id);
    $document_stmt->execute();
    $document_result = $document_stmt->get_result();
    } else {
        die("User not found.");
    }
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .admin-container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #333;
            text-align: center;
        }

        h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        /* User details section */
        .user-details p {
            font-size: 16px;
            color: #333;
            margin: 8px 0;
        }

        .user-details img {
            width: 150px;
            height: auto;
            border-radius: 8px;
            margin-top: 10px;
        }

        /* Download Button */
        .download-button {
            padding: 10px 20px;
            margin-top: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .download-button:hover {
            background-color: #0056b3;
        }

        /* Table Styling for Form Submissions */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        td a {
            color: #007BFF;
            text-decoration: none;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* Print button styling */
        .print-button {
            display: block;
            width: 200px;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            margin: 20px auto;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .print-button:hover {
            background-color: #0056b3;
        }

        /* Back to Admin Panel Link */
        a {
            display: inline-block;
            font-size: 16px;
            color: #007BFF;
            text-decoration: none;
            margin-top: 10px;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Responsive styling for smaller screens */
        @media (max-width: 768px) {
            .admin-container {
                width: 95%;
                padding: 15px;
            }

            h1, h2 {
                font-size: 26px;
            }

            .download-button, .print-button {
                width: 100%;
                font-size: 14px;
                padding: 8px 16px;
            }

            table th, table td {
                font-size: 14px;
                padding: 8px;
            }
        }

        /* Image Styling for Form Submission Details */
        img {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>View User Details</h1>

        <!-- User Details -->
        <div class="user-details">
    <h2>User Details</h2>
    <table>
        <tr>
            <td><strong>Photo:</strong></td>
            <td>
                <img src="uploads/<?php echo htmlspecialchars($user['photo']); ?>" alt="User Photo" style="width: 150px; height: auto;">
                <a href="uploads/<?php echo htmlspecialchars($user['photo']); ?>" download="<?php echo htmlspecialchars($user['photo']); ?>">
                    <button type="button" class="download-button">Download Image</button>
                </a>
            </td>
        </tr>
        <tr>
            <td><strong>ID:</strong></td>
            <td><?php echo htmlspecialchars($user['id']); ?></td>
        </tr>
        <tr>
            <td><strong>Full Name:</strong></td>
            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
        </tr>
        <tr>
            <td><strong>Gender:</strong></td>
            <td><?php echo htmlspecialchars($user['gender']); ?></td>
        </tr>
        <tr>
            <td><strong>Email:</strong></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
        </tr>
        <tr>
            <td><strong>Phone:</strong></td>
            <td><?php echo htmlspecialchars($user['phone']); ?></td>
        </tr>
        <tr>
            <td><strong>Adhaar No:</strong></td>
            <td><?php echo htmlspecialchars($user['aadhaar']); ?></td>
        </tr>
        <tr>
            <td><strong>Birth Date:</strong></td>
            <td><?php echo htmlspecialchars($user['birth_date']); ?></td>
        </tr>
        <tr>
            <td><strong>Address:</strong></td>
            <td><?php echo htmlspecialchars($user['address_line1']); ?></td>
        </tr>
        <tr>
            <td></td>
            <td><?php echo htmlspecialchars($user['address_line2']); ?></td>
        </tr>
        <tr>
            <td><strong>City:</strong></td>
            <td><?php echo htmlspecialchars($user['city']); ?></td>
        </tr>
        <tr>
            <td><strong>Postal Code:</strong></td>
            <td><?php echo htmlspecialchars($user['postal_code']); ?></td>
        </tr>
        <tr>
            <td><strong>Region:</strong></td>
            <td><?php echo htmlspecialchars($user['region']); ?></td>
        </tr>
        <tr>
            <td><strong>Country:</strong></td>
            <td><?php echo htmlspecialchars($user['country']); ?></td>
        </tr>
        <tr>
            <td><strong>Joined:</strong></td>
            <td><?php echo htmlspecialchars($user['time_created']); ?></td>
        </tr>
        <tr>
            <td><strong>Sign:</strong></td>
            <td>
                <img src="uploads/<?php echo htmlspecialchars($user['sign']); ?>" alt="User Signature" style="width: 150px; height: auto;">
                <a href="uploads/<?php echo htmlspecialchars($user['sign']); ?>" download="<?php echo htmlspecialchars($user['sign']); ?>">
                    <button type="button" class="download-button">Download Image</button>
                </a>
            </td>
        </tr>
        <tr>
            <td><strong>Payment Screenshot:</strong></td>
            <td>
                <img src="uploads/<?php echo htmlspecialchars($user['payment_ss']); ?>" alt="Payment Screenshot" style="width: 150px; height: auto;">
                <a href="uploads/<?php echo htmlspecialchars($user['payment_ss']); ?>" download="<?php echo htmlspecialchars($user['payment_ss']); ?>">
                    <button type="button" class="download-button">Download Image</button>
                </a>
            </td>
        </tr>
    </table>
</div>


        <!-- Form Submissions -->
        <div class="form-submissions">
            <h2>Form Submissions</h2>
            <?php if ($form_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Form Type</th>
                            <th>Form Name</th>
                            <th>Submission Date</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($form_row = $form_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($form_row['form_type']); ?></td>
                                <td><?php echo htmlspecialchars($form_row['form_name']); ?></td>
                                <td><?php echo htmlspecialchars($form_row['submission_date']); ?></td>
                                <td>
                                    <a href="view_form.php?form_id=<?php echo urlencode($form_row['form_id']); ?>&form_type=<?php echo urlencode($form_row['form_type']); ?>">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No form submissions found for this user.</p>
            <?php endif; ?>
        </div>
        <h2>Sended Document</h2>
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
        <button class="print-button" onclick="window.print()">Generate PDF</button><br>
        <a href="admin_panel.php">Back to Admin Panel</a>
    </div>
</body>
</html>
