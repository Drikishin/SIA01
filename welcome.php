<?php
session_start();

// Protect the page
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login-form.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all users
$result = $conn->query("SELECT full_name, email, username FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>

<h2>Login Successful ✅</h2>

<p><strong>Full Name:</strong> <?= htmlspecialchars($_SESSION['full_name']) ?></p>
<p><strong>Username:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
<p><strong>Login Time:</strong> <?= $_SESSION['login_time'] ?></p>

<form method="POST" action="logout.php">
    <button type="submit">Logout</button>
</form>

<hr>

<h3>Registered Users</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Full Name</th>
        <th>Username</th>
        <th>Email</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

<?php
$conn->close();
