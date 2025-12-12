<?php
session_start();
include 'conn.php';

// Retrieve and sanitize inputs
$petname = htmlspecialchars($_POST['petname']);
$petownername = htmlspecialchars($_POST['petownername']);
$userid = htmlspecialchars($_POST['userid']);
//$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$password = $_POST['password'];
$phoneno = htmlspecialchars($_POST['phoneno']);
$emailid = htmlspecialchars($_POST['emailid']);

// Prepare the SQL statement
$sql = "INSERT INTO reg(petname, petownername, userid, password, phoneno, emailid) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Check if prepare() returned false
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

// Bind parameters
$stmt->bind_param("ssssss", $petname, $petownername, $userid, $password, $phoneno, $emailid);

// Execute the statement
if ($stmt->execute()) {
				        header("Location: login.html"); 

} else {
    echo "Error: " . htmlspecialchars($stmt->error);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
