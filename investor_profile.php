<?php
session_start();
require 'db_connect.php';

if (isset($_GET['investor_id'])) {
    $investor_id = intval($_GET['investor_id']);
    // Fetch investor information
    $stmt = $conn->prepare("SELECT * FROM investors WHERE investor_id = ?");
    $stmt->bind_param("i", $investor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $investor = $result->fetch_assoc();
    $stmt->close();
} else {
    // Redirect to the main page if no investor ID is provided
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investor Profile - VentureSync</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .profile-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            margin-right: 20px;
            overflow: hidden;
        }
        .profile-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-name {
            font-size: 28px;
            font-weight: 700;
        }
        .profile-info p {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-logo">
                <img src="<?php echo htmlspecialchars($investor['logo'] ?? 'default-logo.png'); ?>" alt="Investor Logo">
            </div>
            <div class="profile-name"><?php echo htmlspecialchars($investor['name']); ?></div>
        </div>
        <div class="profile-info">
            <p><strong>Investment Type:</strong> <?php echo htmlspecialchars($investor['investment_type']); ?></p>
            <p><strong>Budget:</strong>
                <?php
                if (is_numeric($investor['budget'])) {
                    echo '₦ ' . number_format($investor['budget'], 2);
                } else {
                    echo htmlspecialchars($investor['budget']);
                }
                ?>
            </p>
            <p><strong>Profile Link:</strong> <a href="<?php echo htmlspecialchars($investor['profile_link']); ?>" target="_blank"><?php echo htmlspecialchars($investor['profile_link']); ?></a></p>
            <p><strong>LinkedIn URL:</strong> <a href="<?php echo htmlspecialchars($investor['linkedin_url']); ?>" target="_blank"><?php echo htmlspecialchars($investor['linkedin_url']); ?></a></p>
            <p><strong>Funding Style:</strong> <?php echo htmlspecialchars($investor['funding_style']); ?></p>
            <p><strong>Industry Focus:</strong> <?php echo htmlspecialchars($investor['industry_focus']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($investor['location']); ?></p>
            <p><strong>CAC Document:</strong> <a href="<?php echo htmlspecialchars($investor['cac_doc']); ?>" target="_blank">View Document</a></p>
            <p><strong>User ID:</strong> <?php echo htmlspecialchars($investor['user_id']); ?></p>
            <p><strong>Created At:</strong> <?php echo htmlspecialchars($investor['created_at']); ?></p>
            <p><strong>Updated At:</strong> <?php echo htmlspecialchars($investor['updated_at']); ?></p>
        </div>
    </div>
</body>
</html>
