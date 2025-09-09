<?php
require 'db_config.php';
session_start();

// Check if the user is an admin
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Connect to the database
$conn = connect_user_db();

// Query to fetch user data from the users table, including last_login
$query = "SELECT id, username, location, status, last_login FROM users";
$usersResult = $conn->query($query); // Store the result in $usersResult

// Check for account enable/disable actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];

    if (isset($_POST['disable'])) {
        $updateQuery = "UPDATE users SET status = 'disabled' WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    } elseif (isset($_POST['enable'])) {
        $updateQuery = "UPDATE users SET status = 'active' WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }

    // After updating the status, reload the page to see the updated status
    header("Location: admin_panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        /* General Styles */
      body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9; /* Fallback color */
    background-image: url('map.jpg');
    background-size: cover; /* Cover the entire background */
    background-position: center; /* Center the background image */
    background-repeat: no-repeat; /* Prevent tiling of the image */
    margin: 0; /* Remove default margin */
    padding: 0; /* Remove default padding */
    height: 100vh; /* Make sure the body takes full viewport height */
}


      .container {
    width: 90%;
    margin: 0 auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.8); /* White background with 80% opacity */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    margin-top: 40px;
}


        /* Header Styles */
        h1 {
            text-align: center;
            text-size: 17px;
            color: #007bff;
            margin-bottom: 40px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        table td {
            color: #333;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Button Styles */
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

       /*   input[type="submit"]:hover {
            background-color: #007bff;
        }

        input[type="submit"].disable {
            background-color: #007bff;
        }

        input[type="submit"].disable:hover {
            background-color: red;
        } */

        /* Navigation Links */
        nav a {
            color: #007bff;
            text-decoration: none;
            margin-right: 15px;
            font-size: 16px;
        }

        nav a:hover {
            text-decoration: underline;
        }

     /* Logout Link */
a.logout {
    display: inline-block;
    background-color: #dc3545;
    color: #fff;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    position: absolute; /* Change to absolute */
    top: 70px; /* Adjust as needed */
    right: 70px; /* Adjust as needed */
    z-index: 1000; /* Ensure it's on top of other elements */
}

a.logout:hover {
    background-color: #c82333;
}


        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 100%;
                padding: 10px;
            }
            
            table th, table td {
                font-size: 14px;
                padding: 8px;
            }

            nav a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ADMIN  PANEL</h1>

        <!-- Add Navigation Links -->
        <nav>
            <a href="add_weather.php">Add Weather Data</a> |
            <a href="contact_details.php">Contacted Details</a> |
             <a href="adminviewcontact.php">disabled account contact details</a>|
              <a href="adminweatherview.php">Check Weather</a> |
        </nav>

        <!-- User Info Table -->
        <h2>User Information</h2>
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Location</th>
                <th>Status</th>
                <th>Last Login</th> <!-- New Column -->
                <th>Action</th>
            </tr>
            <?php while ($row = $usersResult->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['last_login'] ? date('Y-m-d H:i:s', strtotime($row['last_login'])) : 'Never'; ?></td> <!-- Last Login Display -->
                <td>
                    <?php if ($row['status'] === 'active') { ?>
                        <form action="admin_panel.php" method="post" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <input type="submit" name="disable" value="Disable">
                        </form>
                    <?php } else { ?>
                        <form action="admin_panel.php" method="post" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <input type="submit" name="enable" value="Enable">
                        </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
        
        <a class="logout" href="logout.php">Logout</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>
