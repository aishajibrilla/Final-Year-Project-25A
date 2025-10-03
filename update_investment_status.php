<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $investment_id = $_POST['investment_id'];
    $status = $_POST['status'];

    // Debugging: Log the received values
    error_log("Updating investment ID: $investment_id to status: $status");

    $update_sql = "UPDATE investments SET status = ? WHERE investment_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $status, $investment_id);

    if ($update_stmt->execute()) {
        error_log("Update successful");
        echo "success";
    } else {
        error_log("Update failed: " . $conn->error);
        echo "error: " . $conn->error;
    }

    $update_stmt->close();
}
?>
