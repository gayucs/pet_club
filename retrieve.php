<?php
include 'conn.php';

// Prepare the SQL statement to fetch data from the reg table
$sql = "SELECT * FROM reg";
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
    <title>Registration Table</title>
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
            background-color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: pink; /* Light pink background color */
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #ffb6c1; /* Slightly darker pink for the header */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registration Table</h1>
        <table>
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Pet Owner Name</th>
                    <th>User ID</th>
                    <th>Phone Number</th>
                    <th>Email ID</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch and display each row of data
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['petname']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['petownername']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['userid']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phoneno']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['emailid']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No records found</td></tr>";
                }
				include "retrieve1.php";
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
