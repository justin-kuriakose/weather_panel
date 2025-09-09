<?php
require 'db_config.php';
session_start();

$error_message = ""; // Initialize an error message variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password validation: Minimum 6 characters, at least one uppercase letter and one special character
    if (!preg_match('/^(?=.*[A-Z])(?=.*[\W_]).{6,}$/', $password)) {
        $error_message = "Password must be at least 6 characters long and contain at least one uppercase letter and one special character.";
    }
    // Confirm password match
    elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        $conn = connect_user_db();

        // Check if the username already exists
        $check_query = "SELECT * FROM users WHERE username = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error_message = "This username is already registered.";
        } else {
            // Insert the user data (without password hashing)
            $query = "INSERT INTO users (username, password) VALUES (?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ss", $username, $password);

            if ($stmt->execute()) {
                echo "Registration successful!";
                header("Location: login.php");
                exit();
            } else {
                $error_message = "Error registering user.";
            }

            $stmt->close();
        }
        $check_stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            max-width: 800px;
            margin: 20px auto;
            padding: 60px;
            background-color: rgba(255, 255, 255, 0.6);
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #2e5cb8;
            font-size: 38px;
            font-weight: bold;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            color: #1f8f7a;
            font-weight: bold;
        }

        input, select {
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid #a0d8e8;
            border-radius: 4px;
            color: #333;
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.9);
            outline: none;
        }

        input:focus, select:focus {
            border-color: #4682b4;
            background-color: rgba(255, 255, 255, 1);
        }

        input[type="submit"] {
            background-color: #2e5cb8;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #1f4c89;
        }

        .error-message {
            color: #ff4c4c; /* Red color for errors */
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        a {
            text-align: center;
            color: #1f8f7a;
            text-decoration: none;
            font-size: 16px;
        }

        a:hover {
            text-decoration: underline;
        }

        .eye-icon {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 12px;
            z-index: 2;
        }

        .password-wrapper {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>REGISTER</h1>
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form action="register.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required>
                <i class="eye-icon" id="togglePassword" onclick="togglePassword()">👁️</i>
            </div>
            
            <label for="confirm_password">Confirm Password:</label>
            <div class="password-wrapper">
                <input type="password" id="confirm_password" name="confirm_password" required>
                <i class="eye-icon" id="toggleConfirmPassword" onclick="toggleConfirmPassword()">👁️</i>
            </div>
            
            <input type="submit" value="Register">
        </form>
        <a href="login.php">Login</a>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordIcon = document.getElementById('togglePassword');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.innerHTML = '🙈'; // Change icon to indicate visibility
            } else {
                passwordField.type = 'password';
                passwordIcon.innerHTML = '👁️'; // Change icon back to eye
            }
        }

        function toggleConfirmPassword() {
            const confirmPasswordField = document.getElementById('confirm_password');
            const confirmPasswordIcon = document.getElementById('toggleConfirmPassword');
            if (confirmPasswordField.type === 'password') {
                confirmPasswordField.type = 'text';
                confirmPasswordIcon.innerHTML = '🙈'; // Change icon to indicate visibility
            } else {
                confirmPasswordField.type = 'password';
                confirmPasswordIcon.innerHTML = '👁️'; // Change icon back to eye
            }
        }
    </script>
</body>
</html>
