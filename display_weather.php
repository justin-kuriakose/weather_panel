<?php
session_start();
include 'db_config.php';

$conn = connect_user_db();

$username = $_SESSION['username'];
$query = "SELECT id, temp_unit, humidity_unit, windspeed_unit FROM users WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get user ID and units
$userId = $userData['id'];
$tempUnit = $userData['temp_unit'];
$humidityUnit = $userData['humidity_unit'];
$windspeedUnit = $userData['windspeed_unit'];

// Get city from session or GET request
$city = isset($_SESSION['location']) ? $_SESSION['location'] : null;
if ($city === null && isset($_GET['city'])) {
    $city = $_GET['city'];
    $_SESSION['location'] = $city;
}

function getWindDirection($degree) {
    $directions = ["N", "NNE", "NE", "ENE", "E", "ESE", "SE", "SSE", "S", "SSW", "SW", "WSW", "W", "WNW", "NW", "NNW"];
    $index = round($degree / 22.5) % 16;
    return $directions[$index];
}

// If a city is set, fetch the weather data from OpenWeather API
if ($city) {
    $apiKey = '390d822c526161df6e68874743de5784'; // Replace with your actual OpenWeather API key
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&units=metric&appid={$apiKey}";

    $response = @file_get_contents($apiUrl);
    if ($response === FALSE) {
        $errorMsg = 'Error occurred while fetching weather data. Please check your network connection or enter valid city name.';
    } else {
        $weatherData = json_decode($response, true);
        if (isset($weatherData['main'])) {
            // Fetching current weather details
            $currentTemperature = $weatherData['main']['temp']; // Current temperature
            $humidity = $weatherData['main']['humidity']; // Humidity
            $windSpeed = $weatherData['wind']['speed']; // Wind speed in m/s
            $windDirection = $weatherData['wind']['deg']; // Wind direction in degrees
            $description = $weatherData['weather'][0]['description'];
            $iconCode = $weatherData['weather'][0]['icon']; // Icon code for weather

            // Convert units based on user preferences
            if ($tempUnit === 'Fahrenheit') {
                $currentTemperature = ($currentTemperature * 9 / 5) + 32;
            }
            if ($windspeedUnit === 'mph') {
                $windSpeed = $windSpeed * 2.23694; // Convert from m/s to mph
            }


            // Insert weather data into the weather table
            $insertQuery = "INSERT INTO weather (user_id, city, temperature, humidity, wind_speed, wind_direction, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bind_param("issddds", $userId, $city, $currentTemperature, $humidity, $windSpeed, $windDirection, $description);
            if (!$insertStmt->execute()) {
                $errorMsg = "Error inserting data into the database: " . $insertStmt->error;
            }
            $insertStmt->close();
        } else {
            $errorMsg = "Weather data for {$city} not found.";
        }
    }
} else {
    $errorMsg = 'City not set. Please enter a city name.';
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('map.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .weather-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            width: 300px;
        }
        h1 {
            margin: 0;
        }
        .error {
            color: red;
        }
        .home-button, .search-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            text-decoration: none;
            color: black;
            background-color: #00CCDD;
            border: 1px solid #007bff;
            border-radius: 5px;
        }
        .home-button:hover, .search-button:hover {
            background-color: #007bff;
            color: white;
        }
        .weather-icon {
            width: 50px; /* Adjust icon size */
            height: 50px; /* Adjust icon size */
        }
    </style>
</head>
<body>
    <div class="weather-container">
        <h1>Weather for <?php echo htmlspecialchars($city); ?></h1>
        <?php if (isset($errorMsg)): ?>
            <p class="error"><?php echo $errorMsg; ?></p>
        <?php elseif (isset($weatherData)): ?>
            <p>
                <img src="http://openweathermap.org/img/wn/<?php echo $iconCode; ?>@2x.png" alt="<?php echo htmlspecialchars($description); ?>" class="weather-icon">
            </p>
            <p>Current Temperature: <?php echo round($currentTemperature, 2) . ' ' . ($tempUnit === 'Fahrenheit' ? '°F' : '°C'); ?></p>
            <p>Humidity: <?php echo $humidity . ' %'; ?></p>
            <p>Wind Speed: <?php echo round($windSpeed, 2) . ' ' . $windspeedUnit; ?></p>
            <p>Description: <?php echo htmlspecialchars($description); ?></p>
            <p>Wind Direction: <?php echo getWindDirection($windDirection) . ' (' . round($windDirection, 2) . '°)'; ?></p>
  <?php endif; ?>
        <br>
        <a href="enter_city.php" class="search-button">Search Another City</a>
        <a href="user_dashboard.php" class="home-button">Home</a>
    </div>
</body>
</html