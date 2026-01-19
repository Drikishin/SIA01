<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "users");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$username = trim($_POST['username']);
$password = $_POST['password'];

// Validate input
if (empty($username) || empty($password)) {
    header("Location: login-form.php?error=Please enter username and password");
    exit;
}

// Retrieve user record
$stmt = $conn->prepare(
    "SELECT id, username, email, full_name, password FROM users WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['login_time'] = date("Y-m-d H:i:s");

        header("Location: welcome.php");
        exit;
    } else {
        header("Location: login-form.php?error=Invalid username or password");
        exit;
    }
}


$stmt->close();
$conn->close();
