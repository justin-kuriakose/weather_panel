<?php
require 'db_config.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = connect_user_db();
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $city = $_POST['city'];
    $temperature = $_POST['temperature'];
    $humidity = $_POST['humidity'];
    $wind_speed = $_POST['wind_speed'];
    $wind_direction = $_POST['wind_direction'];
    $description = $_POST['description'];

    $query = "INSERT INTO weather (user_id, city, temperature, humidity, wind_speed, wind_direction, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issddss", $user_id, $city, $temperature, $humidity, $wind_speed, $wind_direction, $description);

    if ($stmt->execute()) {
        $message = '<p class="success">Weather data added successfully!</p>';
    } else {
        $message = '<p class="error">Error adding weather data.</p>';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Weather Data</title>
    <style>
    body {
    background-image: url('map.jpg');
    background-size: cover; /* Ensures the image covers the entire screen */
    margin: 0;
    padding: 20px;
    height: 130vh; /* Makes sure the body is at least the height of the viewport */
}

     
        h1 {
            text-align: center;
            color: red;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin: 15px 0 5px;
            color: blue;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 10px;
            box-sizing: border-box;
            background-color: #f1f3f5;
        }
        textarea {
            resize: vertical;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .success {
            color: #28a745;
            font-weight: bold;
            text-align: center;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Add Weather Data</h1>

    <div class="form-container">
        <?php echo $message; ?>
        <form action="add_weather.php" method="post">
            <label for="user_id">User ID:</label>
            <input type="number" id="user_id" name="user_id" required>

            <label for="city">City:</label>
            <input type="text" id="city" name="city" required>

            <label for="temperature">Temperature (°C):</label>
            <input type="number" step="0.1" id="temperature" name="temperature" required>

            <label for="humidity">Humidity (%):</label>
            <input type="number" step="0.1" id="humidity" name="humidity" required>

            <label for="wind_speed">Wind Speed (m/s):</label>
            <input type="number" step="0.1" id="wind_speed" name="wind_speed" required>

            <label for="wind_direction">Wind Direction:</label>
            <input type="text" id="wind_direction" name="wind_direction" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <input type="submit" value="Add Weather Data">
        </form>
    </div>

</body>
</html>
