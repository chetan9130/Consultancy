<?php
require 'config.php';
require 'vendor/autoload.php'; // Load PHPSpreadsheet

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file']['tmp_name'];

    if ($file) {
        // Load the Excel file
        $spreadsheet = IOFactory::load($file);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Skip the first row (assuming it's a header row)
        array_shift($rows);

        $stmt = $conn->prepare("INSERT INTO user_uploaded_documents (name, document_name, licence_no, expiry_date, contact_details, email) VALUES (?, ?, ?, ?, ?, ?)");
        $skipped_rows = []; // To store skipped rows

        foreach ($rows as $row) {
            // Ensure row has at least 6 columns
            if (count($row) < 6) {
                $skipped_rows[] = implode(",", $row);
                continue;
            }

            // Trim values to remove extra spaces
            $name = trim($row[0]);
            $documentName = trim($row[1]);
            $licenceNo = trim($row[2]);
            $expiryDate = trim($row[3]);
            $contactDetails = trim($row[4]);
            $email = trim($row[5]);

            // Validate expiry date format
            if (!strtotime($expiryDate)) {
                $skipped_rows[] = implode(",", $row);
                continue; // Skip invalid date
            }
            $expiryDate = date('Y-m-d', strtotime($expiryDate));

            // Insert into the database
            $stmt->bind_param("ssssss", $name, $documentName, $licenceNo, $expiryDate, $contactDetails, $email);
            $stmt->execute();
        }

        // Success message
        $message = "Data imported successfully!";
        if (!empty($skipped_rows)) {
            $message .= "\\nWarning: Some rows were skipped due to missing values or incorrect format.";
        }
        echo "<script>alert('$message'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Failed to upload file.'); window.location.href='admin_panel.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel File</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 50px;
        }
        h2 {
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: inline-block;
        }
        input[type="file"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin: 10px 0;
            display: block;
            width: 100%;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h2>Upload Excel File (.xlsx)</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="excel_file" accept=".xlsx" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
