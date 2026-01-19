<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "users");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];

// Basic validation
if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
    header("Location: registration-form.php?error=All fields are required");
    exit;
}

// Check if username already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: registration-form.php?error=Username already exists");
    exit;
}
$stmt->close();

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: registration-form.php?error=Email address already exists");
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $full_name, $email, $username, $hashed_password);

if ($stmt->execute()) {
    // Redirect to login page on success
    header("Location: login.php?success=Registration successful. Please log in.");
    exit;
} else {
    header("Location: registration-form.php?error=Registration failed. Try again.");
    exit;
}

$stmt->close();
$conn->close();
