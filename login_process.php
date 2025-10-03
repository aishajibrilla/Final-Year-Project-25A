<?php
session_start();
require 'db_connect.php';

// Clear existing session data
$_SESSION = array();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: login.php"); // Redirect back to the login page
        exit();
    }

    // Check if email and password are not empty
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields";
        header("Location: login.php"); // Redirect back to the login page
        exit();
    }

    // Query to fetch user
    $sql = "SELECT user_id, first_name, last_name, email, password, user_type FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $_SESSION['error'] = "Error preparing the SQL statement: " . $conn->error;
        header("Location: login.php");
        exit();
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Password is correct, set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_type'] = $user['user_type'];

            // Redirect based on user type
            if ($user['user_type'] === 'startup founder') {
                header("Location: startupMainpage.php");
                exit();
            } else if ($user['user_type'] === 'investor') {
                header("Location: investorMainPage.php");
                exit();
            } else {
                $_SESSION['error'] = "Unknown user type";
                header("Location: login.php");
                exit();
            }
        } else {
            // Password is incorrect
            $_SESSION['error'] = "Invalid email or password";
            header("Location: login.php");
            exit();
        }
    } else {
        // No user found
        $_SESSION['error'] = "Invalid email or password";
        header("Location: login.php");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
