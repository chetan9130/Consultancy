<?php
// Include the connection file
require 'config.php';

if (isset($_POST['submit'])) {
    // Sanitize and get form data
    $full_name = htmlspecialchars($_POST['full_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $aadhaar = htmlspecialchars($_POST['aadhaar']);
    $birth_date = htmlspecialchars($_POST['birth_date']);
    $gender = htmlspecialchars($_POST['gender']);
    $address_line1 = htmlspecialchars($_POST['address_line1']);
    $address_line2 = htmlspecialchars($_POST['address_line2']);
    $country = htmlspecialchars($_POST['country']);
    $city = htmlspecialchars($_POST['city']);
    $region = htmlspecialchars($_POST['region']);
    $postal_code = htmlspecialchars($_POST['postal_code']);
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    // Define upload directory and allowed file types
    $upload_dir = 'uploads/';
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    // Handling file uploads with unique names
    $files = [
        'photo' => uniqid('photo_') . '_' . $_FILES['photo']['name'],
        'sign' => uniqid('sign_') . '_' . $_FILES['sign']['name'],
        'payment_ss' => uniqid('payment_') . '_' . $_FILES['payment_ss']['name']
    ];

    $tmp_files = [
        'photo' => $_FILES['photo']['tmp_name'],
        'sign' => $_FILES['sign']['tmp_name'],
        'payment_ss' => $_FILES['payment_ss']['tmp_name']
    ];

    // Validate uploaded files
    foreach ($files as $key => $file) {
        if (!in_array($_FILES[$key]['type'], $allowed_types) || $_FILES[$key]['size'] > 2000000) {
            echo "<script>alert('Invalid file type or size exceeds 2MB for $key.');</script>";
            exit;
        }
    }

    // Check for duplicate entries in the database
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ? OR aadhaar = ?");
    $check_stmt->bind_param("sss", $email, $phone, $aadhaar);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Email, phone, or Aadhaar number already registered.');window.location.href='login.php'</script>";
    } else {
        // Create upload directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Move uploaded files to the server
        foreach ($files as $key => $file) {
            if (!move_uploaded_file($tmp_files[$key], $upload_dir . $file)) {
                echo "<script>alert('Failed to upload $key file.');</script>";
                exit;
            }
        }

        // Calculate membership dates
        $current_date = new DateTime();
        $membership_start_date = $current_date->format('Y-m-d');
        $membership_end_date = $current_date->modify('+6 months')->format('Y-m-d');
        $status = 'active';

        // Insert user data into the database
        $stmt = $conn->prepare("
        INSERT INTO users 
        (full_name, email, pass, phone, aadhaar, birth_date, gender, address_line1, address_line2, country, city, region, postal_code, photo, sign, payment_ss, membership_start_date, membership_end_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    // Correct number of variables
    $stmt->bind_param(
        "ssssssssssssssssss", 
        $full_name, $email, $pass, $phone, $aadhaar, $birth_date, $gender, $address_line1, $address_line2, 
        $country, $city, $region, $postal_code, $files['photo'], $files['sign'], $files['payment_ss'], 
        $membership_start_date, $membership_end_date
    );
    

        if ($stmt->execute()) {
            // Log notification for admin
            $notification_message = "A new user registered: $full_name ($email).";
            $notif_stmt = $conn->prepare("INSERT INTO notifications (message, status) VALUES (?, 'unread')");
            $notif_stmt->bind_param("s", $notification_message);
            $notif_stmt->execute();

            // Optionally send email to admin
            $admin_email = "admin@example.com";
            $subject = "New User Registration Approval Required";
            $message = "A new user has registered and requires approval:\n\nName: $full_name\nEmail: $email\nPhone: $phone\n\nPlease log in to the admin panel to approve the user.";
            mail($admin_email, $subject, $message);

            echo "<script>alert('Registered successfully. Please wait for admin approval.'); window.location.href='login.php';</script>";
        } else {
            error_log("Database error: " . $stmt->error);
            echo "<script>alert('An error occurred during registration. Please try again.');</script>";
        }

        $stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
