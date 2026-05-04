<?php
require 'config.php';
session_start();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve settings from the form
    $site_title = $conn->real_escape_string($_POST['site_title']);
    $site_email = $conn->real_escape_string($_POST['site_email']);
    $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;

    // Update settings in the database
    $update_query = "
        UPDATE site_settings
        SET 
            site_title = '$site_title', 
            site_email = '$site_email', 
            maintenance_mode = $maintenance_mode
        WHERE id = 1
    ";

    if ($conn->query($update_query) === TRUE) {
        $message = "Settings updated successfully!";
    } else {
        $message = "Error updating settings: " . $conn->error;
    }
}

// Fetch current settings
$settings_query = "SELECT * FROM site_settings WHERE id = 1";
$settings_result = $conn->query($settings_query);
$settings = $settings_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings - Aaradhya Consultancy Services</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        header {
            background: #333;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }

        main {
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        main h1 {
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="checkbox"],
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group input[type="checkbox"] {
            width: auto;
        }

        .form-group button {
            background: #007bff;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-group button:hover {
            background: #0056b3;
        }

        .message {
            margin-bottom: 1rem;
            padding: 0.75rem;
            border: 1px solid #007bff;
            border-radius: 5px;
            background: #d9edf7;
            color: #31708f;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background: #333;
            color: #fff;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Settings</h1>
    </header>

    <main>
        <h1>Site Settings</h1>

        <?php if (!empty($message)): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="site_title">Site Title</label>
                <input type="text" id="site_title" name="site_title" value="<?php echo htmlspecialchars($settings['site_title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="site_email">Site Email</label>
                <input type="email" id="site_email" name="site_email" value="<?php echo htmlspecialchars($settings['site_email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="maintenance_mode">
                    <input type="checkbox" id="maintenance_mode" name="maintenance_mode" <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?>>
                    Enable Maintenance Mode
                </label>
            </div>

            <div class="form-group">
                <button type="submit">Save Settings</button>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2024 Aaradhya Consultancy Services. All Rights Reserved.</p>
    </footer>
</body>
</html>
