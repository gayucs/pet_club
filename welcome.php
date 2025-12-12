<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("Location: login3.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['userid']); ?>!</h2>
    <p>This is a protected page.</p>
    <a href="logout.php">Logout</a>
</body>
</html>