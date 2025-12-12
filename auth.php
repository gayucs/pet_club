<?php
session_start();

// Check if user is logged in, if not, redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Assuming you have stored the admin's username in the session
$adminUsername = $_SESSION['validUsername'];

// Print welcome message
echo "Welcome, $adminUsername!";
?>
