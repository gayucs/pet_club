<?php
session_start();
include('conn.php');  // Include the database connection

if (isset($_POST['userid']) && isset($_POST['password'])) {
    $userid = $_POST['userid'];
    $password = $_POST['password'];

    // Prevent SQL injection
    $userid = stripcslashes($userid);
    $password = stripcslashes($password);
    $userid = mysqli_real_escape_string($conn, $userid);
    $password = mysqli_real_escape_string($conn, $password);

    // Query to check the credentials
    $sql = "SELECT * FROM reg WHERE userid = '$userid' AND password = '$password'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);

    if ($count == 1) {
        $_SESSION['username'] = $userid;
        header('Location: index4.html');
    } else {
        echo '<h1>Login failed. Invalid username or password.</h1>';
    }
} else {
    echo 'Please enter username and password';
}
?>
