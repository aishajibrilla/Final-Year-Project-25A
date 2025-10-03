<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['startup_id'])) {
        die("Startup profile not found. Please save profile first.");
    }

    $startupId = $_SESSION['startup_id'];
    $title = $_POST['title'] ?? '';
    $scope = $_POST['scope'] ?? '';
    $budget = $_POST['budget'] ?? 0;
    $investmentType = $_POST['investment-type'] ?? '';
    $liquidity = $_POST['liquidity'] ?? '';
    $profitLoss = $_POST['profit-loss'] ?? '';
    $foundedDate = $_POST['founded-date'] ?? '';
    $twitterUrl = $_POST['twitter-url'] ?? '';
    $linkedinUrl = $_POST['linkedin-url'] ?? '';

    $stmt = $conn->prepare("UPDATE startups SET title = ?, scope = ?, budget = ?, investment_type = ?, liquidity = ?, profit_loss = ?, founded_date = ?, twitter_url = ?, linkedin_url = ?, updated_at = NOW() WHERE startup_id = ?");
    $stmt->bind_param("ssdssssssi", $title, $scope, $budget, $investmentType, $liquidity, $profitLoss, $foundedDate, $twitterUrl, $linkedinUrl, $startupId);

    if ($stmt->execute()) {
        echo "Requirements updated successfully.";
        header("Location: startupMainpage.php");
        exit(); // Ensure that no further code is executed after the header redirect
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
