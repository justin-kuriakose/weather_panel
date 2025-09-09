<?php
// Start a session for flash messages
session_start();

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

    if ($stmt) {
        $stmt->bind_param("si", $new_status, $contact_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Status updated successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating status.";
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Failed to prepare the update query.";
        $_SESSION['message_type'] = "error";
    }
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
        /* Your existing styles */
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Details</h1>
        
        <!-- Display success or error messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="<?php echo $_SESSION['message_type']; ?>" style="margin-bottom: 20px; padding: 10px; border-radius: 5px; color: white; background-color: <?php echo ($_SESSION['message_type'] === 'success') ? '#28a745' : '#dc3545'; ?>;">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message'], $_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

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
