<?php
session_start(); // Start the session
include('db_config.php'); // Include your database connection file

// Call the function to connect to the user database
$conn = connect_user_db();

// Assuming user_id is stored in session after login
$userId = $_SESSION['user_id'];

// Prepare the SQL statement
$sql = "SELECT city, temperature, humidity, wind_speed, wind_direction, description, recorded_at FROM weather WHERE user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error); // Add error handling in case the prepare fails
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// HTML structure
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather History</title>
    <style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    margin: 0;
    padding: 20px;
    background-image: url('map.jpg');
    background-size: cover; /* This ensures the image covers the entire background */
    background-position: center; /* This centers the background image */
    background-attachment: fixed; /* Keeps the background image fixed when scrolling */
}

    table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
h1{
text-align: center;
color: white;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
    background-color: rgba(255, 255, 255, 0.7); /* Set transparency for table cells */
}

th {
    background-color: rgba(0, 123, 255, 0.8); /* Set a slightly less transparent background for header */
    color: white;
}

.home-button {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.home-button:hover {
    background-color: #0056b3;
}
    </style>
</head>
<body>

<h1>SEARCH History</h1>

<?php
// Display the results in a table
echo "<table>";
echo "<tr>
         <th>City</th>
        <th>Temperature (°C)</th>
        <th>Humidity (%)</th>
        <th>Wind Speed (m/s)</th>
        <th>Wind Direction</th>
        <th>Description</th>
        <th>Recorded At</th>
      </tr>";

// Loop through each row and display the weather data
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['city']) . "</td>";
    echo "<td>" . htmlspecialchars($row['temperature']) . "</td>";
    echo "<td>" . htmlspecialchars($row['humidity']) . "</td>";
    echo "<td>" . htmlspecialchars($row['wind_speed']) . "</td>"; // Make sure this matches the database field
    echo "<td>" . htmlspecialchars($row['wind_direction']) . "</td>"; // Make sure this matches the database field
    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
    echo "<td>" . htmlspecialchars($row['recorded_at']) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Close the prepared statement
$stmt->close();
$conn->close(); // Close the database connection
?>

<a href="user_dashboard.php" class="home-button">Home</a>

</body>
</html>
