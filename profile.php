<?php
require 'db_config.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header("Location: login.php");
    exit();
}

$conn = connect_user_db();
$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_name = $_POST['username'];
    $new_password = $_POST['password'];
    $temp_unit = $_POST['temp_unit'];
    $windspeed_unit = $_POST['windspeed_unit'];

    $conn = connect_user_db();

    // Update username if changed
    if (!empty($new_name) && $new_name !== $username) {
        $query = "UPDATE users SET username = ? WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $new_name, $username);
        if ($stmt->execute()) {
            $_SESSION['username'] = $new_name;
            $username = $new_name;
        }
        $stmt->close();
    }

    // Update password if provided
    if (!empty($new_password)) {
        $query = "UPDATE users SET password = ? WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $new_password, $username);
        $stmt->execute();
        $stmt->close();
    }

$query = "UPDATE users SET temp_unit = ?, windspeed_unit = ? WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $temp_unit, $windspeed_unit, $username);

    if ($stmt->execute()) {
        $_SESSION['profile_message'] = "Profile updated successfully.";
    } else {
        $_SESSION['profile_message'] = "Error updating profile: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('map.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            width: 80%;
            max-width: 320px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px 10px 10px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #007bff;
            margin-bottom: 20px;
            font-size: 42px;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
        }
        input[type="text"], input[type="password"], select {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background-color:rgb(58, 153, 255);
        }
        .message {
            color: #28a745;
            font-weight: bold;
            text-align: center;
        }
        .home-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            text-decoration: none;
            color:white;
            border: 1px solid #007bff;
            border-radius: 5px;
            background-color:rgb(58, 153, 255) ;
        }
        .home-button:hover {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PROFILE</h1>
        <?php
        if (isset($_SESSION['profile_message'])) {
            echo '<p class="message">' . $_SESSION['profile_message'] . '</p>';
            unset($_SESSION['profile_message']);
        }
        ?>
        <form action="profile.php" method="post">
            <label for="username">New Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            
            <label for="password">New Password</label>
            <input type="password" id="password" name="password">

            <label for="temp_unit">Temperature Unit</label>
            <select id="temp_unit" name="temp_unit">
                <option value="Celsius" <?php echo ($user['temp_unit'] == 'Celsius') ? 'selected' : ''; ?>>Celsius</option>
                <option value="Fahrenheit" <?php echo ($user['temp_unit'] == 'Fahrenheit') ? 'selected' : ''; ?>>Fahrenheit</option>
            </select>

            <label for="windspeed_unit">Wind Speed Unit</label>
            <select id="windspeed_unit" name="windspeed_unit">
                <option value="km/h" <?php echo ($user['windspeed_unit'] == 'km/h') ? 'selected' : ''; ?>>km/h</option>
                <option value="mph" <?php echo ($user['windspeed_unit'] == 'mph') ? 'selected' : ''; ?>>mph</option>
            </select>
            
            <input type="submit" value="Update Profile">
        </form>
        <a href="user_dashboard.php" class="home-button">Home</a>
    </div>
</body>
</html>
