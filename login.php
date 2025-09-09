<?php
require 'db_config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $usertype = $_POST['usertype'];

    // Database connection based on user type
    if ($usertype == 'user') {
        $conn = connect_user_db();
        $query = "SELECT * FROM users WHERE username = ?";
    } else if ($usertype == 'admin') {
        $conn = connect_admin_db();
        $query = "SELECT * FROM admins WHERE username = ?";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if ($usertype == 'user') {
            // Check if the account is disabled
            if ($user['status'] === 'disabled') {
                echo "Your account is disabled. Please contact the admin.";
                exit();
            }
            // Check if the account is locked
            if (!is_null($user['lockout_time'])) {
                $lockoutEndTime = strtotime($user['lockout_time']) + (10 * 60 * 60); // Lockout for 10 hours
                $currentTimestamp = time();

                if ($currentTimestamp < $lockoutEndTime) {
                    $remainingTime = $lockoutEndTime - $currentTimestamp;
                    echo "Your account is temporarily locked. Please try again in " . gmdate("H:i:s", $remainingTime) . ".";
                    exit();
                } else {
                    // Reset login attempts and lockout time after lockout period expires
                    $resetLockoutQuery = "UPDATE users SET login_attempts = 0, lockout_time = NULL WHERE username = ?";
                    $resetLockoutStmt = $conn->prepare($resetLockoutQuery);
                    $resetLockoutStmt->bind_param("s", $username);
                    $resetLockoutStmt->execute();
                    $user['login_attempts'] = 0; // Reset login attempts locally
                }
            }
        }

        // Validate login attempts and password for users
        if ($usertype == 'user' && $user['login_attempts'] < 3) {
            // Validate password
            if ($user['password'] == $password) {
                // Reset login attempts and update last login time
                $resetQuery = "UPDATE users SET login_attempts = 0, last_login = NOW() WHERE username = ?";
                $resetStmt = $conn->prepare($resetQuery);
                $resetStmt->bind_param("s", $username);
                $resetStmt->execute();

                // Store session data
                $_SESSION['username'] = $username;
                $_SESSION['usertype'] = $usertype;
                $_SESSION['user_id'] = $user['id']; // Store user ID in session
                $_SESSION['location'] = $user['location']; // Store user location in session
                $_SESSION['last_login'] = $user['last_login']; // Store last login time in session

                // Redirect to user dashboard
                header("Location: user_dashboard.php");
                exit();
            } else {
                // Increment login attempts if the password is incorrect
                $attempts = $user['login_attempts'] + 1;
                $updateQuery = "UPDATE users SET login_attempts = ? WHERE username = ?";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bind_param("is", $attempts, $username);
                $updateStmt->execute();

                if ($attempts >= 3) {
                    // Lock the account for 10 hours after 3 failed attempts
                    $lockoutQuery = "UPDATE users SET lockout_time = NOW() WHERE username = ?";
                    $lockoutStmt = $conn->prepare($lockoutQuery);
                    $lockoutStmt->bind_param("s", $username);
                    $lockoutStmt->execute();
                    echo "Your account is locked due to too many failed login attempts. Please try again in 10 hours.";
                    exit();
                }

                echo "Invalid login credentials. You have " . (3 - $attempts) . " attempt(s) left.";
            }
        } elseif ($usertype == 'admin') {
            // Admin: Validate password (no lockout feature)
            if ($user['password'] == $password) {
                // Reset login attempts and store session data for admin
                $_SESSION['username'] = $username;
                $_SESSION['usertype'] = $usertype;
                $_SESSION['user_id'] = $user['id']; // Store admin ID in session

                // Redirect to admin panel
                header("Location: admin_panel.php");
                exit();
            } else {
                echo "Invalid login credentials.";
            }
        } else {
            echo "Your account has been locked due to too many failed login attempts. Please try again in 10 hours.";
        }
    } else {
        echo "Invalid login credentials.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7ff;
            background-image: url('map.jpg');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            position: relative;
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 450px;
            width: 100%;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #1D24CA;
            font-size: 48px;
            font-weight: 700;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            color: #03346E;
            font-weight: 600;
        }

        input, select {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #a0d8e8;
            border-radius: 8px;
            color: #333;
            font-size: 16px;
            background-color: #fff;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus, select:focus {
            border-color: #4682b4;
            box-shadow: 0 0 8px rgba(70, 130, 180, 0.3);
        }

        input[type="submit"] {
            background-color: #2e5cb8;
            color: white;
            cursor: pointer;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #1f4c89;
            transform: scale(1.05);
        }

        a {
            text-align: center;
            color: #1f8f7a;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

       

        .password-container {
            position: relative;
        }

        .eye-icon {
            position: absolute;
            right: 10px;
            top: 40%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 20px;
            color: #666;
        }

        input[type="password"], input[type="text"] {
            padding-right: 240px; /* Add space for the eye icon */
        }
    </style>
</head>
<body>
    
    <div class="container">
        <h1>LOGIN</h1>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <div class="password-container">
                <input type="password" id="password" name="password" required>
                <i class="eye-icon" id="eye-icon" onclick="togglePassword()">👁️</i>
            </div>

            <label for="usertype">User Type:</label>
            <select id="usertype" name="usertype">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <input type="submit" value="Login">
        </form>
        <h5>Not registered? <a href="register.php"> Register here</a></h5>
        <a href="weather_check.php"> GUEST </a>
        <p>If your account is disabled, please <a href="contact_admin.php">contact the admin</a> for assistance.</p>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var eyeIcon = document.getElementById("eye-icon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.textContent = "🙈"; // Change to the "hide" icon
            } else {
                passwordField.type = "password";
                eyeIcon.textContent = "👁️"; // Change back to the "show" icon
            }
        }
    </script>
</body>
</html>
