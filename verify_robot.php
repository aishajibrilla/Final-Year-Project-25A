<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email']; // Assuming you stored the user's email in the session

    // Fetch user details
    $stmt = $conn->prepare("SELECT user_type FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if ($user['user_type'] == "startup founder") {
            header("Location: startup_info.php");
        } else {
            header("Location: investor_dashboard.php");
        }
    } else {
        echo "User not found.";
    }

    $stmt->close();
}
$conn->close();
?>
