<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phoneno = htmlspecialchars(trim($_POST['phoneno']));
    $description = htmlspecialchars(trim($_POST['description']));

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Connect to the database (update with your database credentials)
    $servername = "localhost:3307";
    $username = "root";
    $password = "root";
    $dbname = "reg";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert data into the database
    $sql = "INSERT INTO contact(name, email, phoneno, description) VALUES ('$name', '$email', '$phoneno', '$description')";

    if ($conn->query($sql) === TRUE) {
       			        header("Location: contact1.html"); 

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the connection
    $conn->close();
} else {
    echo "Invalid request method";
}
?>
