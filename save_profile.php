<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        die("User not logged in.");
    }

    $userId = $_SESSION['user_id'];
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $date = $_POST['date'] ?? '';
    $logo = '';

    // Handle file upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["logo"]["name"]);
        $targetFile = $targetDir . uniqid() . "_" . $fileName;

        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
            $logo = $targetFile;
        }
    }

    $stmt = $conn->prepare("INSERT INTO startups (user_id, logo, address, contact_info, created_at, updated_at)
                            VALUES (?, ?, ?, ?, NOW(), NOW())");

    $stmt->bind_param("isss", $userId, $logo, $address, $contact);

    if ($stmt->execute()) {
        $_SESSION['startup_id'] = $stmt->insert_id; // Save for later use in requirements
        echo "Profile saved successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
