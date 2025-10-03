<?php
session_start();
require 'db_connect.php';

// Check if startup_id is provided in the URL
if (!isset($_GET['startup_id'])) {
    die("Startup ID not provided.");
}

$startup_id = $_GET['startup_id'];

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Fetch the startup details
$startup_sql = "SELECT * FROM startups WHERE startup_id = ?";
$stmt = $conn->prepare($startup_sql);
$stmt->bind_param("i", $startup_id);
$stmt->execute();
$startup_result = $stmt->get_result();

if ($startup_result->num_rows === 0) {
    die("No startup found with the given ID.");
}

$startup = $startup_result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Startup Details - VentureSync</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #24243e, #302b63);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            color: #ffffff;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
            background-size: 300% 100%;
            animation: rainbow 3s linear infinite;
        }

        @keyframes rainbow {
            0% { background-position: 0% 50%; }
            100% { background-position: 300% 50%; }
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .startup-logo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.2);
            display: block;
            margin: 0 auto 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .startup-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5);
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .detail-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .detail-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .detail-card label {
            font-weight: 600;
            font-size: 1.1rem;
            color: #4ecdc4;
            display: block;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-card p {
            font-size: 1rem;
            line-height: 1.6;
            color: #e8e8e8;
            margin-bottom: 8px;
        }

        .detail-card ul {
            list-style: none;
            padding: 0;
        }

        .detail-card ul li {
            padding: 8px 0;
            position: relative;
            padding-left: 20px;
            color: #e8e8e8;
        }

        .detail-card ul li::before {
            content: '✦';
            position: absolute;
            left: 0;
            color: #4ecdc4;
            font-weight: bold;
        }

        a {
            color: #4ecdc4;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #96ceb4;
            text-decoration: underline;
        }

        .invest-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
            margin: 40px auto 0;
            max-width: 300px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }

        .invest-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .invest-btn:hover::before {
            left: 100%;
        }

        .invest-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #764ba2, #667eea);
        }

        .status-badge {
            display: inline-block;
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
        }

        .funding-range {
            font-size: 1.5rem;
            font-weight: 700;
            color: #feca57;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
                margin: 10px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .details-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .startup-logo {
                width: 100px;
                height: 100px;
            }
        }

        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>
</head>
<body>
    <div class="floating-particles">
        <div class="particle" style="width: 4px; height: 4px; left: 10%; animation-delay: 0s; animation-duration: 6s;"></div>
        <div class="particle" style="width: 6px; height: 6px; left: 20%; animation-delay: 1s; animation-duration: 8s;"></div>
        <div class="particle" style="width: 3px; height: 3px; left: 30%; animation-delay: 2s; animation-duration: 7s;"></div>
        <div class="particle" style="width: 5px; height: 5px; left: 40%; animation-delay: 3s; animation-duration: 9s;"></div>
        <div class="particle" style="width: 4px; height: 4px; left: 50%; animation-delay: 4s; animation-duration: 6s;"></div>
        <div class="particle" style="width: 7px; height: 7px; left: 60%; animation-delay: 5s; animation-duration: 8s;"></div>
        <div class="particle" style="width: 3px; height: 3px; left: 70%; animation-delay: 1s; animation-duration: 7s;"></div>
        <div class="particle" style="width: 5px; height: 5px; left: 80%; animation-delay: 2s; animation-duration: 9s;"></div>
        <div class="particle" style="width: 4px; height: 4px; left: 90%; animation-delay: 3s; animation-duration: 6s;"></div>
    </div>

    <div class="container">
        <h1><?= htmlspecialchars($startup['name']) ?></h1>
        <img src="<?= htmlspecialchars($startup['logo']) ?>" alt="Logo" class="startup-logo">

        <div class="details-grid">
            <div class="detail-card">
                <label>Company Name</label>
                <p><?= htmlspecialchars($startup['name']) ?></p>
            </div>

            <div class="detail-card">
                <label>Location</label>
                <p><?= htmlspecialchars($startup['address']) ?></p>
            </div>

            <div class="detail-card">
                <label>Investor Type</label>
                <p><?= htmlspecialchars($startup['investment_type']) ?></p>
            </div>

            <div class="detail-card">
                <label>Funding Style</label>
                <p>Equity-based investments in early-stage startups</p>
            </div>

            <div class="detail-card">
                <label>Investment Focus</label>
                <p>Primarily invests in scalable startups within FinTech, EdTech, and HealthTech. Interested in founders solving real-world problems using tech-enabled solutions.</p>
            </div>

            <div class="detail-card">
                <label>Funding Range</label>
                <p class="funding-range">₦3-10M</p>
            </div>

            <div class="detail-card">
                <label>Investment Criteria</label>
                <ul>
                    <li>Must have a clear business model</li>
                    <li>Strong, committed founding team</li>
                    <li>Tech-driven or tech-enabled product</li>
                </ul>
            </div>

            <div class="detail-card">
                <label>Portfolio Highlights</label>
                <p>Portfolio highlights will be displayed here.</p>
            </div>

            <div class="detail-card">
                <label>Contact Info</label>
                <p><strong>Email:</strong> <?= htmlspecialchars($startup['contact_info']) ?></p>
                <p><strong>LinkedIn:</strong> <a href="<?= htmlspecialchars($startup['linkedin_url']) ?>" target="_blank"><?= htmlspecialchars($startup['linkedin_url']) ?></a></p>
            </div>

            <div class="detail-card">
                <label>Status</label>
                <span class="status-badge">Currently actively investing in Nigeria</span>
            </div>
        </div>

        <a href="<?= $is_logged_in ? 'invest.php?startup_id=' . $startup['startup_id'] : 'login.php' ?>" class="invest-btn">
            <?= $is_logged_in ? '🚀 Invest Now' : '🔐 Login to Invest' ?>
        </a>
    </div>
</body>
</html>