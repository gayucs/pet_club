<!-- login.php -->
<?php
session_start();
include 'conn.php';

// Retrieve and sanitize inputs
$userid = htmlspecialchars($_POST['userid']);
$password = $_POST['password'];

// Prepare the SQL statement
$sql = "SELECT * FROM reg WHERE userid = ?";
$stmt = $conn->prepare($sql);

// Check if prepare() returned false
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

// Bind parameters
$stmt->bind_param("s", $userid);

// Execute the statement
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Password is correct, start a session
    $_SESSION['userid'] = $user['userid'];
    $_SESSION['petownername'] = $user['petownername'];
    echo "Login successful! Welcome, " . htmlspecialchars($user['petownername']);
} else {
    // Invalid credentials
    echo "Invalid username or password.";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
