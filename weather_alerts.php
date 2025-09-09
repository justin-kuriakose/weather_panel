<?php
$alerts = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = urlencode($_POST['city']);
    $apiKey = 'DAP92YYL4V6JDSA3TQB7TPLEC'; // Replace with your API key
    $url = "https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/$city?key=$apiKey";

    // Initialize a CURL session
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Decode the JSON response
    $weatherData = json_decode($response, true);

    // Check for alerts
    $alerts = isset($weatherData['alerts']) ? $weatherData['alerts'] : [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Alert Checker</title>
    <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4; /* Fallback color in case the image doesn't load */
    background-image: url('alert3.jpg'); /* Background image */
    background-size: cover; /* Ensures the image covers the entire area */
    background-position: center; /* Centers the image */
    background-repeat: repeat; /* Prevents the image from repeating */
    height: 100vh; /* Sets the height of the body to 100% of the viewport height */
    margin: 0; /* Removes default margin */
    display: flex; /* Enable flexbox layout */
    justify-content: center; /* Centers items horizontally */
    align-items: center; /* Centers items vertically */
}

.container {
    max-width: 500px; /* Maximum width of the container */
    width: 100%; /* Ensures responsiveness on smaller screens */
    padding: 20px; /* Padding inside the container */
    background: rgba(255, 255, 255, 0.8); /* Light white background with 80% opacity */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    border-radius: 5px; /* Rounded corners */
    text-align: center; /* Centers text inside the container */
}


        h1 {
            text-align: center;
            color: #536493;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input[type="text"] {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            padding: 10px;
            background-color: #536493;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #257180;
        }
 .home-button {
            position: absolute; /* Position the button absolutely */
            top: 20px; /* Distance from the top */
            right: 20px; /* Distance from the right */
            padding: 10px 20px;
            background-color: #007bff; /* Blue background */
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none; /* Remove underline */
        }

        .home-button:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }
    </style>
</head>
<body>
<a href="user_dashboard.php" class="home-button">Home</a>
    <div class="container">
        <h1>Weather Alert </h1>
        <form action="" method="POST">
            <input type="text" name="city" placeholder="Enter City" required>
            <button type="submit">Check Weather Alert</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if (empty($alerts)): ?>
                <p>No weather alerts available for this city.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($alerts as $alert): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($alert['headline']); ?></strong><br>
                            <?php echo htmlspecialchars($alert['description']); ?><br>
                            <small>
                                End Date: <?php echo isset($alert['ends']) ? htmlspecialchars($alert['ends']) : 'N/A'; ?>
                            </small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
