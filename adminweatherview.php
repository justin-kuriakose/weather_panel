<?php
// Check if the form is submitted
$weatherInfo = '';
$errorMsg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = htmlspecialchars($_POST['city']);
    $apiKey = '43c353f75a58c9ba38f7b04a3bbbb536'; // Replace with your OpenWeather API key
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

    $weatherData = @file_get_contents($apiUrl); // Suppress errors with @
    $weather = json_decode($weatherData);

    // Check if the city is found
    if ($weather && $weather->cod == 200) {
        $sunrise = date("H:i:s", $weather->sys->sunrise);
        $sunset = date("H:i:s", $weather->sys->sunset);
        $iconCode = $weather->weather[0]->icon; // Get the weather icon code
        $iconUrl = "http://openweathermap.org/img/wn/{$iconCode}@2x.png"; // URL for the weather icon

        $weatherInfo = "
            <div class='weather-card'>
                <h2>Weather in " . ucfirst($weather->name) . "</h2>
                <img src='{$iconUrl}' alt='Weather Icon' class='weather-icon'>
                <p><strong>Temperature:</strong> " . $weather->main->temp . " °C</p>
                <p><strong>Weather:</strong> " . ucfirst($weather->weather[0]->description) . "</p>
                <p><strong>Humidity:</strong> " . $weather->main->humidity . "%</p>
                <p><strong>Pressure:</strong> " . $weather->main->pressure . " hPa</p>
                <p><strong>Wind Speed:</strong> " . $weather->wind->speed . " m/s</p>
                <p><strong>Sunrise:</strong> $sunrise</p>
                <p><strong>Sunset:</strong> $sunset</p>
            </div>
        ";
    } else {
        $errorMsg = "City not found. Please check the name and try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4ff;
            color: #333;
            background: url('map.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
    max-width: 600px;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.8); /* White with 80% opacity */
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
}
        h1 {
            margin-bottom: 20px;
            font-size: 2rem;
            color: #1976d2; /* Blue color */
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 10px;
            width: calc(100% - 22px);
            border: 2px solid #1976d2; /* Blue border */
            border-radius: 4px;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            border-color: #0d47a1; /* Darker blue on focus */
        }
        button {
    padding: 14px 20px;
    background-color: #1976d2; /* Blue button */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 20px; /* Adjust this value as needed */
}
        button:hover {
            background-color: #0d47a1; /* Darker blue on hover */
        }
        .weather-card {
            margin-top: 20px;
            padding: 15px;
            background-color: #e3f2fd; /* Light blue background */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .weather-card h2 {
            margin: 0;
            font-size: 1.5rem;
            color: #1976d2; /* Blue color */
        }
        .weather-card p {
            margin: 5px 0;
            font-size: 1rem;
        }
        .weather-icon {
            width: 100px; /* Set desired width for the icon */
            height: auto; /* Maintain aspect ratio */
            margin: 10px 0; /* Add some margin around the icon */
        }
        .error {
            color: red;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Weather Data</h1>
        <form method="POST">
            <input type="text" name="city" placeholder="Enter city name" required>
            <button type="submit">Get Weather</button>
        </form>

        <div class="weather-info">
            <?php echo $weatherInfo; ?>
            <?php if ($errorMsg): ?>
                <div class="error"><?php echo $errorMsg; ?></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
