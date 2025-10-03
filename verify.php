<?php
require 'db_connect.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if the token matches and mark the user as verified
    $stmt = $conn->prepare("UPDATE Users SET is_verified = 1 WHERE verification_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Email verified successfully! You can now proceed to the next steps.";
        header("Location: robot_verification.php");
    } else {
        echo "Invalid verification link.";
    }

    $stmt->close();
}
$conn->close();
?>
