<html>
<head>
  
    <style>
        body {
            font-family: 'Helvetica Neue', sans-serif;
            margin: 0;
            padding: 0;
            background: url('map.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 26px;
            color: #007bff;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #007bff;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .uv-index-guide {
            margin-top: 20px;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.1);
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.2);
        }
        th {
            background-color: #007bff;
            color: white;
        }
        td {
            background-color: rgba(255, 255, 255, 0.6);
        }
        .home-button {
            display: block;
            width: 100px;
            padding: 10px;
            margin: 30px auto 0;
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

<div class="container">
    <h2>PREVIOUS 6 DAYS WEATHER</h2>
    <form method="GET" action="">
        <div class="form-group">
            <label for="city">CITY NAME:</label>
            <input type="text" id="city" name="city" required>
        </div>
        <input type="submit" value="Get Weather">
    </form>
<a href="user_dashboard.php" class="home-button">Home</a>
<?php
if (isset($_GET['city'])) {
    $city = htmlspecialchars($_GET['city']);
    $apiKey = '511ebadec37c403b9d4154045241610'; // Replace with your WeatherAPI key
    $url = "http://api.weatherapi.com/v1/history.json?key=$apiKey&q=$city&dt=";

    // Display UV Index Guide
    echo '<div class="uv-index-guide">';
    echo '<strong>UV Index Levels:</strong> ';
    echo '0-2: Low, 3-5: Moderate, 6-7: High, 8-10: Very High, 11+: Extreme';
    echo '</div>';

    // Display weather for today and the past 6 days
    $days = 6; // Past 6 days plus today
    $currentDate = date('Y-m-d');

    echo '<table>';
    echo '<thead>
            <tr>
                <th>Date</th>
                <th>Condition</th>
                <th>Min Temperature (°C)</th>
                <th>Max Temperature (°C)</th>
                <th>Humidity (%)</th>
                <th>Wind Speed (kph)</th>
                <th>Precipitation (mm)</th>
                <th>Visibility (km)</th>
                <th>Sunrise</th>
                <th>Sunset</th>
                <th>UV Index</th>
            </tr>
          </thead>';
    echo '<tbody>';
    
    // Loop for today and the past 6 days
    for ($i = 1; $i <= $days; $i++) { // Change the loop to include today
        $date = date('Y-m-d', strtotime("-$i days", strtotime($currentDate)));
        $weatherUrl = $url . $date;

        // Fetch weather data from API
        $response = file_get_contents($weatherUrl);
        if ($response === FALSE) {
            echo '<p>Error fetching weather data.</p>';
            break;
        }

        $weatherData = json_decode($response, true);

        if (isset($weatherData['forecast']['forecastday'][0])) {
            $dayData = $weatherData['forecast']['forecastday'][0];
            $date = $dayData['date'];
            $condition = $dayData['day']['condition']['text'];
            $minTemp = $dayData['day']['mintemp_c'];
            $maxTemp = $dayData['day']['maxtemp_c'];
            $humidity = $dayData['day']['avghumidity'];
            $windSpeed = $dayData['day']['maxwind_kph'];
            $precipitation = $dayData['day']['totalprecip_mm'];
            $visibility = $dayData['day']['avgvis_km'];
            $sunrise = $dayData['astro']['sunrise'];
            $sunset = $dayData['astro']['sunset'];
            $uvIndex = $dayData['day']['uv'];

            // Display row in table
            echo "<tr>
                    <td>$date</td>
                    <td>$condition</td>
                    <td>$minTemp</td>
                    <td>$maxTemp</td>
                    <td>$humidity</td>
                    <td>$windSpeed</td>
                    <td>$precipitation</td>
                    <td>$visibility</td>
                    <td>$sunrise</td>
                    <td>$sunset</td>
                    <td>$uvIndex</td>
                  </tr>";
        } else {
            echo "<tr><td colspan='11'>No data available for $date.</td></tr>";
        }
        // Adding a delay between API calls (1 second)
        sleep(1);
    }
    echo '</tbody></table>';
}
?>
