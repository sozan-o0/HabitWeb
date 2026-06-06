<?php
require_once __DIR__ . '/config/db.php'; // connect database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate (simple)
    if ($name === '' || $email === '' || $password === '') {
        die("Please fill all fields.");
    }

    // Check if email already exists
    $stmt = $mysqli->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('This email already exists! Try another.'); window.location.href='signup.html';</script>";
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $insert = $mysqli->prepare("INSERT INTO users (name, email, password_hash, user_type) VALUES (?, ?, ?, 'user')");
    $insert->bind_param("sss", $name, $email, $password_hash);
    $insert->execute();

  #  echo "<script>alert('Account created successfully! You can now log in.'); window.location.href='login.html';</script>"; awa datbata login awja userdashboard

  // Automatically log the user in after signup:
session_start();
$_SESSION['user_id'] = $mysqli->insert_id;
$_SESSION['user_type'] = 'user';

// Redirect to user dashboard
header("Location: user_dashboard.php");
exit;

    exit;
}
