<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$investor_id = $_SESSION['user_id'];

// Handle both GET (initial page load) and POST (form submission)
$startup_id = null;
if (isset($_GET['startup_id']) && !empty($_GET['startup_id'])) {
    $startup_id = intval($_GET['startup_id']);
} elseif (isset($_POST['startup_id']) && !empty($_POST['startup_id'])) {
    $startup_id = intval($_POST['startup_id']);
}

if (!$startup_id) {
    echo "<script>alert('No startup selected.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Fetch startup info
$startup_sql = "SELECT * FROM startups WHERE startup_id = ?";
$stmt = $conn->prepare($startup_sql);
$stmt->bind_param("i", $startup_id);
$stmt->execute();
$result = $stmt->get_result();
$startup = $result->fetch_assoc();

if (!$startup) {
    echo "<script>alert('Startup not found for ID: " . $startup_id . "'); window.location.href='dashboard.php';</script>";
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $startup_id = intval($_POST['startup_id']);
    $user_id = $_SESSION['user_id'];
    
    // Get the investor_id from the investors table using user_id
    $investor_sql = "SELECT investor_id FROM investors WHERE user_id = ?";
    $investor_stmt = $conn->prepare($investor_sql);
    $investor_stmt->bind_param("i", $user_id);
    $investor_stmt->execute();
    $investor_result = $investor_stmt->get_result();
    $investor_data = $investor_result->fetch_assoc();
    
    if (!$investor_data) {
        echo "<script>alert('Investor profile not found. Please complete your profile first.'); window.location.href='additionalInvestorInfo.php';</script>";
        exit();
    }
    
    $investor_id = $investor_data['investor_id'];
    $amount = floatval($_POST['amount']);
    $message = $_POST['message'];
    $investment_date = date('Y-m-d');
    $status = 'pending';
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;

    // Validate input
    if ($amount <= 0) {
        echo "<script>alert('Please enter a valid investment amount.');</script>";
    } else {
        $insert_sql = "INSERT INTO investments 
            (startup_id, investor_id, amount, message, investment_date, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iidsssss", $startup_id, $investor_id, $amount, $message, $investment_date, $status, $created_at, $updated_at);
        
        if ($insert_stmt->execute()) {
            echo "<script>alert('Investment request sent successfully!'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to send investment request. Error: " . $insert_stmt->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invest in <?= htmlspecialchars($startup['name']) ?></title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #764ba2, #667eea);
            color: white;
            padding: 60px 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        h2 {
            text-align: center;
            background: linear-gradient(45deg, #fff, #f0f8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .startup-info {
            margin-bottom: 30px;
        }

        .startup-info p {
            font-size: 15px;
            margin: 8px 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        .submit-btn {
            margin-top: 20px;
            background: #4dff91;
            color: #222;
            font-weight: bold;
            padding: 12px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .submit-btn:hover {
            background: #36e07a;
        }

        a.back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #ccc;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Invest in <?= htmlspecialchars($startup['name']) ?></h2>

    <div class="startup-info">
        <p><strong>Title:</strong> <?= htmlspecialchars($startup['title']) ?></p>
        <p><strong>Scope:</strong> <?= htmlspecialchars($startup['scope']) ?></p>
        <p><strong>Budget:</strong> <?= htmlspecialchars($startup['budget']) ?></p>
        <p><strong>Liquidity:</strong> <?= htmlspecialchars($startup['liquidity']) ?></p>
        <p><strong>Profit/Loss:</strong> <?= htmlspecialchars($startup['profit_loss']) ?></p>
    </div>

    <form method="POST" action="invest.php?startup_id=<?php echo $startup['startup_id']; ?>">
        <input type="hidden" name="startup_id" value="<?php echo $startup['startup_id']; ?>">
        
        <label for="amount">Investment Amount:</label>
        <input type="number" name="amount" step="0.01" min="0.01" required>

        <label for="message">Bargain Message:</label>
        <textarea name="message" required></textarea>

        <button type="submit" class="submit-btn">Send Investment Request</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>