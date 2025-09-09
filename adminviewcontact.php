<?php
// Database connection details
$servername = "localhost";  // Replace with your server name
$db_username = "root";      // Replace with your database username
$db_password = "";          // Replace with your database password
$dbname = "user_db";  // Replace with your database name

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get all pending contact requests
$query = "SELECT * FROM contact_requests" ;
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin View Contact Requests</title>
    <style>
       body {
            font-family: Arial, sans-serif;
            background-image: url('map.jpg'); /* Replace with your image path */
            background-size: cover;
            margin: 0;
            padding: 20px;
            color: white;
        }

        h1 {
            text-align: center;
            padding: 20px;
            color: white;
            margin: 0;
            font-size: 38px;
        }

table {
    width: 80%;
    margin: 30px auto;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    background: rgba(255, 255, 255, 0.9); /* White background with 90% opacity */
}

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
    background: rgba(255, 255, 255, 0.9); /* Transparent background for table headers and cells */
    padding: 10px;
    border: 1px solid black;
}

th {
    background-color: rgba(0, 123, 255, 0.9); /* Semi-transparent blue background for headers */
    color: white;
}
        td {
            background-color: white;
            color: #555;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        form {
            display: inline-block;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .message {
            color: #555;
        }

        .no-requests {
            text-align: center;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>
<body>

<h1>Contact Requests</h1>

<?php
if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Username</th>
                <th>Message</th>
                <th>Created At</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['username']}</td>
                <td class='message'>{$row['message']}</td>
                <td>{$row['created_at']}</td>
               
                </td>
              </tr>";
    }
    
    echo "</table>";
} else {
    echo "<p class='no-requests'>No pending requests.</p>";
}

$conn->close();
?>

</body>
</html>