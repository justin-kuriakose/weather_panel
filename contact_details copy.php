<?php
// Database connection
require 'db_config.php'; // Include your database connection file

$conn = connect_user_db(); // Your function to connect to the database

// Check if a status update was submitted
if (isset($_POST['update_status'])) {
    $contact_id = $_POST['contact_id'];
    $new_status = $_POST['status'];

    // Update the status in the database
    $update_query = "UPDATE contact SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_status, $contact_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch contact details from the database
$query = "SELECT * FROM contact";
$result = $conn->query($query);

// Check if there are records
if ($result->num_rows > 0) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details</title>
    <style>
      body {
    background-image: url('map.jpg');
    background-size: cover;
    margin: 0;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #007bff;
}
.container {
    max-width: 900px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.8); /* White with 80% opacity */
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 10px;
    text-align: left;
    border: 1px solid black;
}
th {
    background-color: #007bff;
    color: white;
}
tr:hover {
    background-color: #f1f1f1;
}
@media (max-width: 600px) {
    table {
        font-size: 14px;
    }
}

/* Style the select dropdown */
.status-form select {
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #007bff;
    background-color: #fff;
    color: #007bff;
    font-weight: bold;
    cursor: pointer;
    outline: none;
    transition: all 0.3s ease;
}

.status-form select:hover {
    background-color: #007bff;
    color: white;
}

/* Style the update button */
.status-form button {
    margin-left: 10px;
    padding: 6px 12px;
    background-color: #28a745;
    border: none;
    border-radius: 4px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.status-form button:hover {
    background-color: #218838;
}

/* Align dropdown and button horizontally */
.status-form {
    display: flex;
    align-items: center;
}

/* Responsive adjustments */
@media (max-width: 600px) {
    .status-form {
        flex-direction: column;
        align-items: flex-start;
    }
    .status-form button {
        margin-left: 0;
        margin-top: 10px;
    }
}

        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Details</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch rows and display them
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['message']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                    echo "<td>";
                    ?>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="contact_id" value="<?php echo $row['id']; ?>">
                        <select name="status">
                            <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                            <option value="solved" <?php if ($row['status'] == 'solved') echo 'selected'; ?>>Solved</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                    <?php
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
} else {
    echo "<p>No contact details found.</p>";
}

$conn->close();
?>
