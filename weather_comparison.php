<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header("Location: login.php");
    exit();
}

/**
 * Fetches weather data for a given city using the OpenWeather API.
 *
 * @param string $city The name of the city.
 * @return array|null The weather data as an associative array, or null on failure.
 */
function get_weather_data($city) {
    $apiKey = "bf837218a85d2f83def24a647cf7ec10"; // Replace with your actual OpenWeather API key
    $encodedCity = urlencode($city); // Encode the city name to handle spaces and special characters
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$encodedCity}&appid={$apiKey}&units=metric"; // Fetch current weather data in metric units

    // Initialize cURL session for better error handling
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // Verify SSL certificate

    $response = curl_exec($ch);

    if ($response === false) {
        curl_close($ch);
        return null;
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode !== 200 || !isset($data['main'])) {
        return null;
    }

    // Return relevant weather data including wind direction, pressure, sunrise, and sunset
    return [
        'temp' => $data['main']['temp'], // Current temperature
        'humidity' => $data['main']['humidity'], // Humidity
        'windspeed' => $data['wind']['speed'], // Wind speed
        'winddeg' => $data['wind']['deg'], // Wind direction in degrees
        'description' => $data['weather'][0]['description'], // Weather description
        'pressure' => $data['main']['pressure'], // Atmospheric pressure
        'sunrise' => $data['sys']['sunrise'], // Sunrise time (UNIX timestamp)
        'sunset' => $data['sys']['sunset'], // Sunset time (UNIX timestamp)
    ];
}

/**
 * Converts wind direction from degrees to cardinal direction.
 *
 * @param int $degrees The wind direction in degrees.
 * @return string The cardinal direction.
 */
function degrees_to_cardinal($degrees) {
    $cardinals = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
    $index = round($degrees / 45) % 8;
    return $cardinals[$index];
}

// Initialize variables
$weather1 = null;
$weather2 = null;
$city1 = '';
$city2 = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user inputs
    $city1 = trim($_POST['city1']);
    $city2 = trim($_POST['city2']);

    if (empty($city1) || empty($city2)) {
        $errorMessage = "Please enter both city names.";
    } else {
        $weather1 = get_weather_data($city1);
        $weather2 = get_weather_data($city2);

        if (!$weather1 || !$weather2) {
            $errorMessage = "One or both of the cities could not be found or an error occurred while fetching the data. Please check the city names and try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Comparison</title>
    <style>
       body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f7f9;
    background-image: url('map.jpg'); /* Corrected filename */
    background-size: cover;
    overflow-y: auto; /* Enable vertical scrolling */
}

.container {
    max-width: 600px; /* Reduced maximum width */
    margin: 30px auto; /* Adjusted margin for less space above and below */
    padding: 15px; /* Reduced padding for smaller internal spacing */
    background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white background */
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); /* Slightly darker shadow for better visibility */
    position: relative;
    z-index: 2; /* Ensure the container is above the canvas */
    min-height: calc(100vh - 150px); /* Reduced minimum height */
}


h1 {
    text-align: center;
    color: #1D24CA;
}

form div {
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 8px;
}

input[type="text"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    background-color: #3498db;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 5px;
    width: 100%;
    font-size: 16px;
}

button:hover {
    background-color: #4379F2;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 10px;
    text-align: left;
}

th {
    background-color: #f2f2f2;
}

.error {
    color: red;
    margin-top: 20px;
    text-align: center;
}

a {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

canvas {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1; /* Ensure the canvas is behind other content */
    pointer-events: none; /* Prevent the canvas from interfering with other elements */
}

    </style>
</head>
<body>
    <canvas id="rain"></canvas> <!-- Canvas is placed for full-screen effect -->
    <div class="container">
        <h1>WEATHER COMPARISON</h1>
        <form method="post">
            <div>
                <label for="city1">City 1:</label>
                <input type="text" name="city1" id="city1" value="<?php echo htmlspecialchars($city1); ?>" required>
            </div>
            <div>
                <label for="city2">City 2:</label>
                <input type="text" name="city2" id="city2" value="<?php echo htmlspecialchars($city2); ?>" required>
            </div>
            <button type="submit">Compare</button>
        </form>

        <?php if (!empty($errorMessage)): ?>
            <p class="error"><?php echo htmlspecialchars($errorMessage); ?></p>
        <?php endif; ?>

        <?php if ($weather1 && $weather2): ?>
    <h2>Comparison Results:</h2>
    <table>
        <tr>
            <th>Attribute</th>
            <th><?php echo htmlspecialchars($city1); ?></th>
            <th><?php echo htmlspecialchars($city2); ?></th>
        </tr>
        <tr>
            <td>Current Temperature</td>
            <td><?php echo htmlspecialchars($weather1['temp']); ?> °C</td>
            <td><?php echo htmlspecialchars($weather2['temp']); ?> °C</td>
        </tr>
        <tr>
            <td>Humidity</td>
            <td><?php echo htmlspecialchars($weather1['humidity']); ?>%</td>
            <td><?php echo htmlspecialchars($weather2['humidity']); ?>%</td>
        </tr>
        <tr>
            <td>Wind Speed</td>
            <td><?php echo htmlspecialchars($weather1['windspeed']); ?> m/s</td>
            <td><?php echo htmlspecialchars($weather2['windspeed']); ?> m/s</td>
        </tr>
        <tr>
            <td>Wind Direction</td>
            <td><?php echo degrees_to_cardinal($weather1['winddeg']); ?> (<?php echo htmlspecialchars($weather1['winddeg']); ?>°)</td>
            <td><?php echo degrees_to_cardinal($weather2['winddeg']); ?> (<?php echo htmlspecialchars($weather2['winddeg']); ?>°)</td>
        </tr>
        <tr>
            <td>Description</td>
            <td><?php echo htmlspecialchars($weather1['description']); ?></td>
            <td><?php echo htmlspecialchars($weather2['description']); ?></td>
        </tr>
        <tr>
            <td>Pressure</td>
            <td><?php echo htmlspecialchars($weather1['pressure']); ?> hPa</td>
            <td><?php echo htmlspecialchars($weather2['pressure']); ?> hPa</td>
        </tr>
        <tr>
            <td>Sunrise</td>
            <td><?php echo date("H:i:s", $weather1['sunrise']); ?></td>
            <td><?php echo date("H:i:s", $weather2['sunrise']); ?></td>
        </tr>
        <tr>
            <td>Sunset</td>
            <td><?php echo date("H:i:s", $weather1['sunset']); ?></td>
            <td><?php echo date("H:i:s", $weather2['sunset']); ?></td>
        </tr>
    </table>
<?php endif; ?>


        <a href="user_dashboard.php">HOME</a>
    </div>
    
</body>
</html>
