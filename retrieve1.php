<?php
include 'conn.php';

// Prepare the SQL statement to fetch data from the contact table
$sql = "SELECT * FROM contact";
$result = $conn->query($sql);

// Check if the query was successful
if ($result === false) {
    die('Error: ' . htmlspecialchars($conn->error));
}

// Start output buffering
ob_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: green;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: blue; /* Light red background color */
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #ff9999; /* Slightly darker red for the header */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Table</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch and display each row of data
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phoneno']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No contacts found</td></tr>";
                } 
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// End output buffering and flush output
ob_end_flush();

// Close the database connection
$conn->close();
?>
