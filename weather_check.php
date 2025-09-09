<?php
session_start(); // Keep session start for potential login checks

$weatherData = null;
$errorMsg = "";

// Check if a city has been submitted
if (isset($_GET['city'])) {
    $city = $_GET['city'];

    // Your OpenWeatherMap API key
    $apiKey = '390d822c526161df6e68874743de5784'; // Replace with your actual API key
    $apiUrl = "http://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

    $response = @file_get_contents($apiUrl);

    if ($response === FALSE) {
        $errorMsg = 'Error occurred while fetching weather data. Please check your API key or network connection.';
    } else {
        $weatherData = json_decode($response, true);

        if (isset($weatherData['main'])) {
            // Prepare data
            $temperature = $weatherData['main']['temp'];
            $humidity = $weatherData['main']['humidity'];
            $windSpeed = $weatherData['wind']['speed'];
            $description = $weatherData['weather'][0]['description'];
            $icon = $weatherData['weather'][0]['icon'];
        } else {
            $errorMsg = "Weather data for {$city} not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
        }
        .container {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 700px;
            text-align: center;
        }
        .container h1 {
            margin-bottom: 20px;
        }
        .container p {
            margin: 10px 0;
        }
        .error {
            color: red;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 80%;
            max-width: 300px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            border: none;
            background-color: #3498db;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #2980b9;
        }
        .weather-icon img {
            width: 100px;
        }
        .login-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .login-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Weather Check</h1>
        <form action="weather_check.php" method="get">
            <input type="text" name="city" placeholder="Enter city name" required>
            <input type="submit" value="Get Weather">
        </form>

        <?php if ($weatherData): ?>
            <h2><?php echo htmlspecialchars($city); ?></h2>
            <div class="weather-icon">
                <img src="http://openweathermap.org/img/w/<?php echo htmlspecialchars($icon); ?>.png" alt="<?php echo htmlspecialchars($description); ?>">
            </div>
            <p>Temperature: <?php echo htmlspecialchars($temperature); ?> °C</p>
            <p>Humidity: <?php echo htmlspecialchars($humidity); ?>%</p>
            <p>Wind Speed: <?php echo htmlspecialchars($windSpeed); ?> m/s</p>
            <p>Description: <?php echo htmlspecialchars($description); ?></p>
        <?php elseif ($errorMsg): ?>
            <p class="error"><?php echo htmlspecialchars($errorMsg); ?></p>
        <?php endif; ?>

        <!-- Add a login button that links to login.php -->
        <a href="login.php" class="login-button">Login</a>
    </div>
</body>
</html>
