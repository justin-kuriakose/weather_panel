<?php
// OpenWeather API key
$apiKey = 'bf837218a85d2f83def24a647cf7ec10'; // Replace with your actual OpenWeather API key

// Function to fetch the 5-day weather forecast for a city
function getWeatherData($city) {
    global $apiKey;

    // API endpoint URL
    $url = "https://api.openweathermap.org/data/2.5/forecast?q=$city&units=metric&appid=$apiKey";

    // Initialize cURL
    $ch = curl_init();
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // Execute the request and get the response
    $response = curl_exec($ch);

    // Close cURL
    curl_close($ch);

    // Decode JSON response into PHP array
    $data = json_decode($response, true);

    // Check if the request was successful
    if (isset($data['list'])) {
        return $data['list'];
    } else {
        return null;
    }
}

// Function to get wind direction in cardinal direction
function getWindDirection($degrees) {
    if ($degrees >= 337.5 || $degrees < 22.5) return 'N';
    elseif ($degrees >= 22.5 && $degrees < 67.5) return 'NE';
    elseif ($degrees >= 67.5 && $degrees < 112.5) return 'E';
    elseif ($degrees >= 112.5 && $degrees < 157.5) return 'SE';
    elseif ($degrees >= 157.5 && $degrees < 202.5) return 'S';
    elseif ($degrees >= 202.5 && $degrees < 247.5) return 'SW';
    elseif ($degrees >= 247.5 && $degrees < 292.5) return 'W';
    elseif ($degrees >= 292.5 && $degrees < 337.5) return 'NW';
}

// If the form is submitted, process the city input
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city = $_POST['city'];

    // Fetch weather data for the city
    $weatherData = getWeatherData($city);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5-Day Weather Forecast</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('map.jpg'); /* Replace with your image path */
            background-size: cover;
            margin: 0;
            padding: 20px;
            color: white;
        }
        h1 {
            color: #fff;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            font-size: 18px;
            color: #fff;
        }
        input[type="text"] {
            padding: 10px;
            font-size: 16px;
            margin-right: 10px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff; /* Blue button */
            color: white;
            border: none;
            cursor: pointer;
        }
        .weather-details {
            background: rgba(0, 0, 0, 0.7); /* Transparent black background */
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .home-button {
    position: absolute; /* Allows for top-right positioning */
    top: 20px; /* 20px from the top */
    right: 20px; /* 20px from the right */
    width: 100px;
    padding: 10px;
    text-align: center;
    background-color: #007bff;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.home-button:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>

<h1>Enter a City to Get Next 5-Days Weather Forecast</h1>

<form method="POST">
    <label for="city">City:</label>
    <input type="text" id="city" name="city" required>
    <input type="submit" value="Get Weather">
</form>

<?php if (isset($weatherData)): ?>
    <div class="weather-details">
        <h2>Next 5-Day Weather Forecast for <?php echo htmlspecialchars($city); ?></h2>
        <table>
            <tr>
                <th>Date & Time</th>
                <th>Min Temp (°C)</th>
                <th>Max Temp (°C)</th>
                <th>Wind Speed (m/s)</th>
                <th>Wind Direction</th>
                <th>Condition</th>
            </tr>
            <?php
            // Loop through each forecast
            foreach ($weatherData as $day) {
                // Convert wind speed from m/s to km/h for display
                $windSpeedKmh = $day['wind']['speed'] * 3.6; // Conversion factor from m/s to km/h
                $windDirection = getWindDirection($day['wind']['deg']); // Get wind direction

                echo "<tr>";
                echo "<td>" . date('Y-m-d H:i', $day['dt']) . "</td>";
                echo "<td>" . $day['main']['temp_min'] . "</td>";
                echo "<td>" . $day['main']['temp_max'] . "</td>";
                echo "<td>" . round($windSpeedKmh, 2) . "</td>"; // Display wind speed
                echo "<td>" . $windDirection . "</td>"; // Display wind direction
                echo "<td>" . htmlspecialchars($day['weather'][0]['description']) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
<?php endif; ?>

<a href="user_dashboard.php" class="home-button">Home</a>

</body>
</html>
