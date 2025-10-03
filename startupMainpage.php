    <?php
    session_start();
    require 'db_connect.php';

    $startup = null;
    $investors = [];
    $investmentRequests = [];
    $isLoggedIn = isset($_SESSION['user_id']);

    if ($isLoggedIn) {
        $user_id = $_SESSION['user_id'];
        // Fetch startup information
        $stmt = $conn->prepare("SELECT * FROM startups WHERE user_id = ? LIMIT 1");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $startup = $result->fetch_assoc();
            if ($startup) {
                $startupId = $startup['startup_id'];
                // Fetch investment requests for the startup with 'pending' status
                $investmentQuery = "SELECT i.*, inv.name as investor_name, inv.logo as investor_logo
                                FROM investments i
                                JOIN investors inv ON i.investor_id = inv.investor_id
                                WHERE i.startup_id = ? AND i.status = 'pending'";
                $investmentStmt = $conn->prepare($investmentQuery);
                $investmentStmt->bind_param("i", $startupId);
                $investmentStmt->execute();
                $investmentResult = $investmentStmt->get_result();
                if ($investmentResult) {
                    $investmentRequests = $investmentResult->fetch_all(MYSQLI_ASSOC);
                } else {
                    echo "Error fetching investment requests: " . $conn->error;
                }
                $investmentStmt->close();
            }
        }
        $stmt->close();
    }

    // Fetch all investors from the database
    $investorQuery = "SELECT investor_id, user_id, name, logo, investment_type, budget, profile_link, location FROM investors";
    $investorResult = $conn->query($investorQuery);
    if ($investorResult) {
        $investors = $investorResult->fetch_all(MYSQLI_ASSOC);
    } else {
        echo "Error fetching investors: " . $conn->error;
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Main Page - VentureSync</title>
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
            .navbar {
                width: 100%;
                padding: 20px 40px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                position: fixed;
                top: 0;
                left: 0;
                z-index: 10;
                color: white;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .nav-logo {
                font-weight: 800;
                font-size: 24px;
                background: linear-gradient(45deg, #fff, #f0f8ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .nav-banner {
                font-size: 20px;
                font-weight: bold;
                opacity: 0.9;
            }
            .nav-links a {
                color: white;
                font-weight: 600;
                margin-left: 20px;
                text-decoration: none;
                padding: 8px 16px;
                border-radius: 20px;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }
            .nav-links a::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }
            .nav-links a:hover::before {
                left: 100%;
            }
            .nav-links a:hover {
                background: rgba(255, 255, 255, 0.1);
                transform: translateY(-2px);
            }
            .container {
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                padding: 120px 20px 100px;
            }
            .header {
                text-align: center;
                margin-bottom: 40px;
            }
            .header h1 {
                font-size: 36px;
                font-weight: 700;
                margin-bottom: 8px;
                background: linear-gradient(45deg, #fff, #f0f8ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .header p {
                opacity: 0.8;
                font-size: 18px;
                max-width: 700px;
                margin: 0 auto;
            }
            .investors-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 30px;
                width: 100%;
                max-width: 1200px;
                padding: 20px;
            }
            .investor-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                padding: 24px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .investor-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }
            .investor-logo {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.2);
                display: flex;
                justify-content: center;
                align-items: center;
                margin-bottom: 16px;
                overflow: hidden;
            }
            .investor-logo img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
            }
            .investor-name {
                font-size: 22px;
                font-weight: 700;
                margin-bottom: 8px;
                background: linear-gradient(45deg, #fff, #f0f8ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .investor-type {
                font-size: 16px;
                opacity: 0.8;
                margin-bottom: 12px;
            }
            .investor-budget {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 16px;
                color: #4dff91;
            }
            .contact-btn {
                width: 100%;
                padding: 12px;
                background: linear-gradient(45deg, #667eea, #764ba2);
                border: none;
                border-radius: 12px;
                color: white;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                margin-top: 12px;
            }
            .contact-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }
            .contact-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }
            .contact-btn:hover::before {
                left: 100%;
            }
            .contact-btn:active {
                transform: translateY(-1px);
            }
            .footer {
                background: rgba(0, 0, 0, 0.2);
                backdrop-filter: blur(10px);
                padding: 40px 20px;
                text-align: center;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                margin-top: auto;
            }
            .footer-content {
                max-width: 800px;
                margin: 0 auto;
            }
            .footer h3 {
                margin-bottom: 20px;
                font-size: 24px;
                font-weight: 700;
            }
            .social-links {
                display: flex;
                justify-content: center;
                gap: 20px;
                margin-bottom: 24px;
            }
            .social-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 50px;
                height: 50px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                color: white;
                text-decoration: none;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }
            .social-link::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(45deg, #667eea, #764ba2);
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .social-link:hover {
                transform: translateY(-5px) scale(1.1);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            }
            .social-link:hover::before {
                opacity: 1;
            }
            .social-link svg {
                width: 24px;
                height: 24px;
                position: relative;
                z-index: 1;
            }
            .footer-text {
                opacity: 0.7;
                font-size: 14px;
            }
            .check-profile-btn {
                width: 100%;
                padding: 12px;
                background: rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.4);
                border-radius: 12px;
                color: white;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                margin-top: 12px;
                text-decoration: none;
                display: inline-block;
                text-align: center;
            }
            .check-profile-btn:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }
            .disabled-btn {
                background: rgba(255, 255, 255, 0.1);
                cursor: not-allowed;
                opacity: 0.7;
            }
            .disabled-btn:hover {
                transform: none;
                box-shadow: none;
            }
            .investment-requests-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 20px;
                width: 100%;
                max-width: 1200px;
                padding: 20px;
            }
            .investment-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                padding: 20px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .investment-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }
            .investment-actions {
                display: flex;
                justify-content: space-between;
                margin-top: 15px;
            }
            .accept-btn, .reject-btn {
                padding: 8px 16px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-weight: bold;
            }
            .accept-btn {
                background-color: #4CAF50;
                color: white;
            }
            .reject-btn {
                background-color: #f44336;
                color: white;
            }
            @media (max-width: 768px) {
                .navbar {
                    padding: 15px 20px;
                    flex-direction: column;
                    gap: 10px;
                }
                .nav-banner {
                    font-size: 16px;
                }
                .investors-grid, .investment-requests-grid {
                    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                    padding: 10px;
                }
                .social-links {
                    flex-wrap: wrap;
                }
            }
            @media (max-width: 480px) {
                .header h1 {
                    font-size: 28px;
                }
                .nav-links {
                    display: flex;
                    gap: 10px;
                }
                .nav-links a {
                    margin-left: 0;
                }
                .investors-grid, .investment-requests-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
        <nav class="navbar">
            <div class="nav-logo">VentureSync</div>
            <div class="nav-banner">Where Innovation Meets Investment</div>
            <div class="nav-links">
                <?php if ($isLoggedIn && $startup): ?>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="<?php echo htmlspecialchars($startup['logo'] ?? 'default-profile.png'); ?>"
                            alt="Profile"
                            style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white;">
                        <span style="font-weight: 600;"><?php echo htmlspecialchars($startup['name']); ?></span>
                    </div>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>

        <div class="container">
            <div class="header">
                <h1>Investment Requests</h1>
                <p>View and manage investment requests from potential investors.</p>
            </div>
            <div class="investment-requests-grid">
                <?php foreach ($investmentRequests as $request): ?>
                    <div class="investment-card" id="investment-<?php echo $request['investment_id']; ?>">
                        <div class="investor-logo">
                            <img src="<?php echo htmlspecialchars($request['investor_logo'] ?? 'default-logo.png'); ?>" alt="Investor Logo">
                        </div>
                        <div class="investor-name"><?php echo htmlspecialchars($request['investor_name']); ?></div>
                        <div class="investment-details">
                            <p><strong>Amount:</strong> $<?php echo htmlspecialchars($request['amount']); ?></p>
                            <p><strong>Message:</strong> <?php echo htmlspecialchars($request['message']); ?></p>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($request['investment_date']); ?></p>
                            <p><strong>Status:</strong> <span class="investment-status"><?php echo !empty($request['status']) ? htmlspecialchars($request['status']) : 'accepted'; ?></span></p>
                        </div>
                        <div class="investment-actions">
                            <button onclick="updateInvestmentStatus(<?php echo $request['investment_id']; ?>, 'accepted')" class="accept-btn">Accept</button>
                            <button onclick="updateInvestmentStatus(<?php echo $request['investment_id']; ?>, 'rejected')" class="reject-btn">Reject</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="container">
            <div class="header">
                <h1>Meet Our Investors</h1>
                <p>Discover a diverse range of investors ready to support innovative startups like yours. Connect with potential partners who can provide the funding and expertise you need to grow.</p>
            </div>
            <div class="investors-grid">
                <?php foreach ($investors as $investor): ?>
                    <div class="investor-card">
                        <div class="investor-logo">
                            <img src="<?php echo htmlspecialchars($investor['logo'] ?? 'default-logo.png'); ?>" alt="Investor Logo">
                        </div>
                        <div class="investor-name"><?php echo htmlspecialchars($investor['name']); ?></div>
                        <div class="investor-type"><?php echo htmlspecialchars($investor['location']); ?></div>
                        <div class="investor-type"><?php echo htmlspecialchars($investor['investment_type']); ?></div>
                        <div class="investor-budget">Budget: <?php echo htmlspecialchars($investor['budget']); ?></div>
                        <a href="<?php echo $isLoggedIn ? 'investor_profile.php?investor_id=' . htmlspecialchars($investor['investor_id']) : '#'; ?>"
                        class="check-profile-btn <?php echo !$isLoggedIn ? 'disabled-btn' : ''; ?>"
                        <?php echo !$isLoggedIn ? 'onclick="return false;"' : ''; ?>>Check Profile</a>
                        <a href="<?php echo $isLoggedIn ? 'https://mail.google.com/mail/?view=cm&fs=1&to=contact@' . htmlspecialchars(str_replace(' ', '', $investor['name'])) . '.com' : '#'; ?>"
                        class="contact-btn <?php echo !$isLoggedIn ? 'disabled-btn' : ''; ?>"
                        <?php echo !$isLoggedIn ? 'onclick="return false;"' : ''; ?> target="_blank">Contact</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <footer class="footer">
            <div class="footer-content">
                <h3>Connect with VentureSync</h3>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                </div>
                <p class="footer-text">&copy; 2025 VentureSync. Connecting innovators with investors worldwide.</p>
            </div>
        </footer>

        

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const investorCards = document.querySelectorAll('.investor-card, .investment-card');
                investorCards.forEach((card, index) => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.transition = 'all 0.5s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });

                const contactButtons = document.querySelectorAll('.contact-btn');
                contactButtons.forEach(button => {
                    button.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-3px)';
                        this.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.2)';
                    });
                    button.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'none';
                    });
                });
            });

            function updateInvestmentStatus(investmentId, status) {
                console.log(`Updating investment ID: ${investmentId} to status: ${status}`);

                fetch('update_investment_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `investment_id=${investmentId}&status=${status}`
                })
                .then(response => response.text())
                .then(data => {
                    console.log(`Response from server: ${data}`);
                    const statusElement = document.querySelector(`#investment-${investmentId} .investment-status`);
                    if (statusElement) {
                        statusElement.textContent = status;
                    }
                    alert(`Investment ${status} successfully!`);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to update investment status.');
                });
            }
        </script>
    </body>
    </html>
