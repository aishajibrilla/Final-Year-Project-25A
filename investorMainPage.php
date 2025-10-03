<?php
session_start();
require 'db_connect.php';

// Check if the user is logged in
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$is_logged_in = $user_id !== null;

// Fetch investor info if logged in
$investor = null;
$stmt = null; // Initialize $stmt to avoid undefined variable warnings
if ($is_logged_in) {
    $sql = "SELECT * FROM investors WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $investor = $result->fetch_assoc();
        $stmt->close(); // Close the statement only if it was successfully initialized
    }
}

// Fetch all startups
$startup_sql = "SELECT * FROM startups";
$startup_result = $conn->query($startup_sql);

// Fetch all investments made by this investor (user_id)
$investment_sql = "
    SELECT
        i.investment_id,
        i.amount,
        i.status,
        i.investment_date,
        s.startup_id,
        s.name,
        s.title,
        s.logo,
        s.contact_info,
        s.investment_type,
        s.budget
    FROM investments i
    JOIN startups s ON i.startup_id = s.startup_id
    WHERE i.investor_id = ?
    ORDER BY i.investment_date DESC
";
$investment_stmt = $conn->prepare($investment_sql);
$investor_id = $investor['investor_id'] ?? 0;
$investment_stmt->bind_param("i", $investor_id);
$investment_stmt->execute();
$investments_result = $investment_stmt->get_result();
$investment_stmt->close(); // Close the investment statement
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investor Dashboard - VentureSync</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 80px 20px 40px;
            min-height: 100vh;
            margin: 0;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            box-sizing: border-box;
        }
        .nav-logo {
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(45deg, #fff, #f0f8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }
        .card {
            max-width: 600px;
            margin: 60px auto 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        h2 {
            text-align: center;
            background: linear-gradient(45deg, #fff, #f0f8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .info-group {
            margin-top: 20px;
        }
        .info-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 16px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }
        a.edit-btn, a.auth-btn {
            display: inline-block;
            background: #fff;
            color: #333;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin-left: 5px;
            white-space: nowrap;
        }
        a.edit-btn:hover, a.auth-btn:hover {
            background: #eee;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .startups-section {
            margin: 60px auto 20px;
            max-width: 1000px;
        }
        .startup-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            backdrop-filter: blur(12px);
        }
        .startup-logo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }
        .startup-details {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .startup-details h3 {
            margin: 0;
            font-size: 18px;
            color: #fff;
        }
        .startup-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #ddd;
        }
        .view-more-link {
            color: #4dff91;
            text-decoration: none;
            margin-top: 10px;
        }
        .view-more-link:hover {
            text-decoration: underline;
        }
        
        /* Investment Status Table Styles */
        .investment-section {
            margin: 60px auto 20px;
            max-width: 1000px;
        }
        .investment-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            overflow: hidden;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .investment-table th {
            background: rgba(255, 255, 255, 0.15);
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .investment-table td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #ddd;
        }
        .investment-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 70px;
        }
        .status-pending {
            background-color: #ff9800;
            color: #fff;
        }
        .status-approved {
            background-color: #4CAF50;
            color: white;
        }
        .table-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }
        .no-investments {
            text-align: center;
            padding: 40px;
            color: #ddd;
            font-style: italic;
        }

        .contact-info-cell {
            max-width: 200px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

    </style>
</head>
<body>
    <div class="navbar">
        <div class="nav-logo">VentureSync</div>
        <div class="user-info">
            <?php if ($is_logged_in && $investor): ?>
                <img src="<?= htmlspecialchars($investor['logo'] ?? 'default-logo.png') ?>" alt="Logo">
                <span><?= htmlspecialchars($investor['name'] ?? 'Investor') ?></span>
            <?php else: ?>
                <a href="login.php" class="auth-btn">Login</a>
                <a href="register.php" class="auth-btn">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($is_logged_in && $investor): ?>
        <div class="card">
            <h2>Welcome, <?= htmlspecialchars($investor['name'] ?? 'Investor') ?></h2>
            <div class="info-group">
                <div class="info-label">Investment Type</div>
                <div class="info-value"><?= htmlspecialchars($investor['investment_type'] ?? 'Not set') ?></div>
            

            </div>
            <div class="info-group">
                <div class="info-label">Budget</div>
                <div class="info-value"><?= htmlspecialchars($investor['budget'] ?? 'Not set') ?></div>
            </div>
            <div class="info-group">
                <div class="info-label">Profile Link</div>
                <div class="info-value">
                    <a href="<?= htmlspecialchars($investor['profile_link'] ?? '#') ?>" target="_blank" style="color:#4dff91;">
                        <?= htmlspecialchars($investor['profile_link'] ?? 'No link provided') ?>
                    </a>
                </div>
            </div>
            <a href="editInvestorProfile.php" class="edit-btn">Edit Profile</a>
             <a href="index.php" class="edit-btn">Back  To Home Page</a>
        </div>
    <?php endif; ?>

    <!-- Investment Status Table Section -->
    <div class="investment-section">
        <h2>My Investment Requests</h2>
        <?php if ($investments_result->num_rows > 0): ?>
            <table class="investment-table">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Startup Name</th>
                        <th>Title</th>
                        <th>Investment Type</th>
                        <th>Budget</th>
                        <th>Amount Invested</th>
                        <th>Investment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $investments_result->data_seek(0);
                    while ($investment = $investments_result->fetch_assoc()): 
                        $status_display = '';
                        $status_class = '';
                        
                        if ($investment['status'] === 'pending') {
                            $status_display = 'Pending';
                            $status_class = 'status-pending';
                        } elseif ($investment['status'] === '' || $investment['status'] === null) {
                            $status_display = 'Approved';
                            $status_class = 'status-approved';
                        } else {
                            $status_display = ucfirst($investment['status']);
                            $status_class = 'status-pending';
                        }
                    ?>
                        <tr>
                            <td>
                                <img src="<?= htmlspecialchars($investment['logo']) ?>" alt="<?= htmlspecialchars($investment['name']) ?>" class="table-logo">
                            </td>
                            <td><?= htmlspecialchars($investment['name']) ?></td>
                            <td><?= htmlspecialchars($investment['title']) ?></td>
                            <td><?= htmlspecialchars($investment['investment_type']) ?></td>
                            <td><?= htmlspecialchars($investment['budget']) ?></td>
                            <td><?= htmlspecialchars($investment['amount']) ?></td>
                            <td><?= $investment['investment_date'] ? date('M j, Y', strtotime($investment['investment_date'])) : 'N/A' ?></td>
                            <td>
                                <span class="status-badge <?= $status_class ?>">
                                    <?= $status_display ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_more.php?startup_id=<?= $investment['startup_id'] ?>" class="view-more-link">View Details</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-investments">
                <p>You haven't made any investment requests yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="startups-section">
        <h2>Available Startups</h2>
        <?php if ($startup_result->num_rows > 0): ?>
            <?php while ($startup = $startup_result->fetch_assoc()): ?>
                <div class="startup-card">
                    <img src="<?= htmlspecialchars($startup['logo']) ?>" alt="Startup Logo" class="startup-logo">
                    <div class="startup-details">
                        <div>
                            <h3><?= htmlspecialchars($startup['name']) ?> - <?= htmlspecialchars($startup['title']) ?></h3>
                            <p><strong>Scope:</strong> <?= htmlspecialchars($startup['scope']) ?></p>
                            <p><strong>Budget:</strong> <?= htmlspecialchars($startup['budget']) ?></p>
                        </div>
                        <div>
                            <p><strong>Investment Type:</strong> <?= htmlspecialchars($startup['investment_type']) ?></p>
                            <p><strong>Liquidity:</strong> <?= htmlspecialchars($startup['liquidity']) ?></p>
                            <p><strong>Profit/Loss:</strong> <?= htmlspecialchars($startup['profit_loss']) ?></p>
                        </div>
                        <a href="view_more.php?startup_id=<?= $startup['startup_id'] ?>" class="view-more-link">View more</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#fff;">No startups available at the moment.</p>
        <?php endif; ?>
    </div>

<?php $conn->close(); ?>
</body>
</html>