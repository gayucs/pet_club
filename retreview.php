<?php
include 'conn.php';

// Prepare the SQL statement to fetch data from redreview table
$sql = "SELECT * FROM redreview";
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
    <title>Red Review Table</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Red Review Table</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Reviewer Name</th>
                <th>Review Content</th>
                <th>Rating</th>
                <th>Review Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch and display each row of data
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['reviewer_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['review_content']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rating']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['review_date']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No reviews found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php
// End output buffering and flush output
ob_end_flush();

// Close the database connection
$conn->close();
?>
