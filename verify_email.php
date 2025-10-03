<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $verificationCode = $_POST['verificationCode'];

    // Check if the verification code matches
    $stmt = $conn->prepare("SELECT verification_code FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $user['verification_code'] == $verificationCode) {
        // Mark the user as verified
        $updateStmt = $conn->prepare("UPDATE Users SET is_verified = 1 WHERE email = ?");
        $updateStmt->bind_param("s", $email);
        $updateStmt->execute();
        echo "Email verified successfully!";
    } else {
        echo "Invalid verification code.";
    }

    $stmt->close();
    $updateStmt->close();
}
$conn->close();
?>
