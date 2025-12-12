<?php
include 'conn.php';

$petname = $_POST['petname'];
$petownername = $_POST['petownername'];
$userid = $_POST['userid'];
$password = $_POST['password'];
$phoneno = $_POST['phoneno'];
$emailid = $_POST['emailid'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO reg(petname, petownername, userid, password, phoneno, emailid) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $petname, $petownername, $userid, $password, $phoneno, $emailid);

if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
