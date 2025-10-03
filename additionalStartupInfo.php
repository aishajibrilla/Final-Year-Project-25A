<?php
session_start();
require 'db_connect.php';

// Fetch all startups
$startup_sql = "SELECT name, budget FROM startups";
$startup_result = $conn->query($startup_sql);
$startups = [];
if ($startup_result->num_rows > 0) {
    $startups = $startup_result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Startup Dashboard - VentureSync</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"><animate attributeName="opacity" values="0.1;0.3;0.1" dur="3s" repeatCount="indefinite"/></circle><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.15)"><animate attributeName="opacity" values="0.15;0.4;0.15" dur="4s" repeatCount="indefinite"/></circle><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.2)"><animate attributeName="opacity" values="0.2;0.5;0.2" dur="2s" repeatCount="indefinite"/></circle></svg>') repeat;
            animation: float 20s infinite linear;
            pointer-events: none;
            z-index: -1;
        }
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-100vh) rotate(360deg); }
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            margin-bottom: 30px;
            text-align: center;
        }
        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .sidebar-menu {
            flex: 1;
        }
        .sidebar-menu ul {
            list-style: none;
        }
        .sidebar-menu li {
            margin-bottom: 15px;
        }
        .sidebar-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            display: block;
            padding: 10px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        .main-content {
            flex: 1;
            padding: 40px;
        }
        .profile-section, .requirements-section, .startups-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .section-header {
            margin-bottom: 20px;
        }
        .section-header h2 {
            font-size: 24px;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 16px;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.4);
        }
        button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 24px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        table th {
            font-weight: 700;
        }
        table tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Startup Dashboard</h2>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="#" class="active" onclick="showSection('profile')">Profile</a></li>
                    <li><a href="#" onclick="showSection('requirements')">Add Requirements</a></li>
                    <li><a href="#" onclick="showSection('startups')">View Startups</a></li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div id="profile" class="profile-section" enctype="multipart/form-data">
                <div class="section-header">
                    <h2>Profile Information</h2>
                </div>
                <form method="post" action="save_profile.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Startup Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your startup name">
                    </div>
                    <div class="form-group">
                        <label for="logo">Upload Logo</label>
                        <input type="file" id="logo" name="logo">
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="Enter your address">
                    </div>
                    <div class="form-group">
                        <label for="date">Upload Date</label>
                        <input type="date" id="date" name="date">
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact</label>
                        <input type="text" id="contact" name="contact" placeholder="Enter your contact information">
                    </div>
                    <button type="submit">Save Profile</button>
                </form>
            </div>
            <div id="requirements" class="requirements-section" style="display: none;">
                <div class="section-header">
                    <h2>Add Requirements</h2>
                </div>
                <form method="POST" action="save_requirements.php">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter the title">
                    </div>
                    <div class="form-group">
                        <label for="scope">Scope</label>
                        <textarea id="scope" name="scope" placeholder="Describe the scope"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="budget">Budget</label>
                        <input type="text" id="budget" name="budget" placeholder="Enter the budget">
                    </div>
                    <div class="form-group">
                        <label for="investment-type">Type of Investment</label>
                        <select id="investment-type" name="investment-type">
                            <option value="">Select investment type</option>
                            <option value="seed">Seed Funding</option>
                            <option value="angel">Angel Investment</option>
                            <option value="venture">Venture Capital</option>
                            <option value="private-equity">Private Equity</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="liquidity">Liability</label>
                        <input type="text" id="liquidity" name="liquidity" placeholder="Enter liquidity details">
                    </div>
                    <div class="form-group">
                        <label for="profit-loss">Profit/Loss</label>
                        <input type="text" id="profit-loss" name="profit-loss" placeholder="Enter profit/loss details">
                    </div>
                    <div class="form-group">
                        <label for="founded-date">Founded Date</label>
                        <input type="date" id="founded-date" name="founded-date">
                    </div>
                    <div class="form-group">
                        <label for="twitter-url">Twitter URL</label>
                        <input type="url" id="twitter-url" name="twitter-url" placeholder="Enter Twitter URL">
                    </div>
                    <div class="form-group">
                        <label for="linkedin-url">LinkedIn URL</label>
                        <input type="url" id="linkedin-url" name="linkedin-url" placeholder="Enter LinkedIn URL">
                    </div>
                    <button type="submit">Submit Requirements</button>
                </form>
            </div>
            <div id="startups" class="startups-section" style="display: none;">
                <div class="section-header">
                    <h2>List of Startups</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Budget</th>
                            <th>Invested</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($startups as $startup): ?>
                            <tr>
                                <td><?= htmlspecialchars($startup['name']) ?></td>
                                <td>$<?= htmlspecialchars($startup['budget']) ?></td>
                                <td><?= rand(0, 1) ? 'Yes' : 'No'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        function showSection(sectionId) {
            // Hide all sections
            document.getElementById('profile').style.display = 'none';
            document.getElementById('requirements').style.display = 'none';
            document.getElementById('startups').style.display = 'none';

            // Show the selected section
            document.getElementById(sectionId).style.display = 'block';

            // Update active link in sidebar
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('onclick').includes(sectionId)) {
                    link.classList.add('active');
                }
            });
        }
    </script>
</body>
</html>
