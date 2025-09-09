<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
          body {
    background-image: url('map.jpg');
    background-size: cover; /* Ensures the image covers the entire screen */
    margin: 0;
    padding: 20px;
}
      .container {
    max-width: 600px;
    margin: auto;
    background: rgba(255, 255, 255, 0.8); /* White with 80% opacity */
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

        h1 {
            text-align: center;
            color: #333;
            font-size:40px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            color: black;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #03346E;
        }
        .success {
            color: #28a745;
            text-align: center;
        }
        .error {
            color: #dc3545;
            text-align: center;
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
    <div class="container">
        <h1>Contact Us</h1>
        <form action="contact.php" method="post">
            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" required>

            <label for="userName">UserName:</label>
            <input type="text" id="userName" name="userName" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <input type="submit" value="Send Message">
        </form>
<a href="user_dashboard.php" class="home-button">Home</a>

<?php
$servername = "localhost"; // Change if necessary
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "user_db"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize input
    $Name = htmlspecialchars(trim($_POST['Name']));
    $userName = htmlspecialchars(trim($_POST['userName']));
    $email = htmlspecialchars(trim($_POST['email']));
    $address = htmlspecialchars(trim($_POST['address']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Prepare and bind statement
    $stmt = $conn->prepare("INSERT INTO contact (name, username, email, address, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $Name, $userName, $email, $address, $message);

    // Execute statement and provide feedback
    if ($stmt->execute()) {
        echo "<p class='success'>Message sent successfully!</p>";
    } else {
        echo "<p class='error'>Failed to send message. Please try again later.</p>";
    }

    $stmt->close();
}

$conn->close();
?>

    </div>
</body>
</html>
