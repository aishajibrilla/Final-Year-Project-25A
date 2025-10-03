<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $investment_type = $_POST['investment_type'];
    $budget = $_POST['budget'];
    $profile_link = $_POST['profile_link'];
    $linkedin_url = $_POST['linkedin_url'];
    $funding_style = $_POST['funding_style'];
    $industry_focus = $_POST['industry_focus'];
    $location = $_POST['location']; // New location field
    $logo = '';
    $cac_doc = '';

    // Upload logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $logoPath = $uploadDir . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
        $logo = $logoPath;
    }

    // Upload CAC document
    if (isset($_FILES['cac_doc']) && $_FILES['cac_doc']['error'] == 0) {
        $cacPath = $uploadDir . basename($_FILES['cac_doc']['name']);
        move_uploaded_file($_FILES['cac_doc']['tmp_name'], $cacPath);
        $cac_doc = $cacPath;
    }

    // Insert into investors table
    $stmt = $conn->prepare("INSERT INTO investors
        (user_id, name, logo, investment_type, budget, profile_link, linkedin_url, funding_style, industry_focus, location, cac_doc, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");

    $stmt->bind_param("issssssssss", $user_id, $name, $logo, $investment_type, $budget, $profile_link, $linkedin_url, $funding_style, $industry_focus, $location, $cac_doc);

    if ($stmt->execute()) {
        echo "<script>alert('Investor profile saved successfully!'); window.location.href='investorMainPage.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complete Investor Profile - VentureSync</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 60px 20px;
            min-height: 100vh;
        }
        .form-container {
            max-width: 600px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(15px);
            padding: 40px;
            margin: 0 auto;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            background: linear-gradient(45deg, #fff, #f0f8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 16px;
        }
        input[type="file"] {
            background-color: #fff;
            color: #333;
        }
        button {
            width: 100%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Complete Investor Profile</h2>
        <form action="additionalInvestorinfo.php" method="POST" enctype="multipart/form-data">
            <label for="name">Investor Name</label>
            <input type="text" name="name" id="name" required>

            <label for="logo">Upload Logo</label>
            <input type="file" name="logo" id="logo" accept="image/*" required>

            <label for="investment_type">Investment Type</label>
            <select name="investment_type" id="investment_type" required>
                <option value="">Select type</option>
                <option value="Angel Investing">Angel Investing</option>
                <option value="Venture Capital">Venture Capital</option>
                <option value="Private Equity">Private Equity</option>
                <option value="Impact Investing">Impact Investing</option>
            </select>

            <label for="budget">Investment Budget</label>
            <input type="text" name="budget" id="budget" placeholder="e.g., ₦1M - ₦10M" required>

            <label for="profile_link">Profile Website</label>
            <input type="url" name="profile_link" id="profile_link" placeholder="https://example.com" required>

            <label for="linkedin_url">LinkedIn URL</label>
            <input type="url" name="linkedin_url" id="linkedin_url" placeholder="https://linkedin.com/in/example" required>

            <label for="funding_style">Funding Style</label>
            <input type="text" name="funding_style" id="funding_style" placeholder="e.g., Seed, Series A, etc." required>

            <label for="industry_focus">Industry Focus</label>
            <input type="text" name="industry_focus" id="industry_focus" placeholder="e.g., Tech, Agriculture, Health" required>

            <label for="location">Location</label>
            <input type="text" name="location" id="location" placeholder="e.g., Lagos, Nigeria" required>

            <label for="cac_doc">CAC Document (PDF)</label>
            <input type="file" name="cac_doc" id="cac_doc" accept=".pdf" required>

            <button type="submit">Save Investor Profile</button>
        </form>
    </div>
</body>
</html>
