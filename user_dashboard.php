<?php
session_start();
include 'db_config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$conn = connect_user_db(); // Adjust according to your configuration function

// Fetch the current location
$stmt = $conn->prepare("SELECT location FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($location);
$stmt->fetch();
$stmt->close();


// Handle location update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['location'])) {
    $newLocation = $_POST['location'];

    // Update the user's location
    $stmt = $conn->prepare("UPDATE users SET location = ? WHERE username = ?");
    $stmt->bind_param("ss", $newLocation, $username);
    
    if ($stmt->execute()) {
        $successMsg = "Location updated successfully!";
        $_SESSION['location'] = $newLocation; // Update session location
        header("Location: user_dashboard.php"); // Redirect to refresh the page
        exit();
    } else {
        $errorMsg = "Failed to update location.";
    }

    $stmt->close();
}

// Close the database connection
$conn->close();

// Determine if the alert has already been shown
$alertShown = isset($_SESSION['alert_shown']) ? $_SESSION['alert_shown'] : false;

// Set the alert as shown in session and delete from the database if shown
if (!empty($alerts) && !$alertShown) {
    $_SESSION['alert_shown'] = true;
    $showAlert = true;

} else {
    $showAlert = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
      body {
    font-family: 'Arial', sans-serif;
    background-color: #e0f7ff;
    background-image: url('map.jpg');
    background-size: cover;
    background-position: center;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

header {
    background-color: rgba(0, 0, 0, 0.8);
    padding: 1px 0; /* Reduced top padding */
    text-align: center;
    font-size: 30px;
    width: 100%;
    position: absolute;
    top: 0;
    left: 0;
    color: #1D24CA;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.5);
    height: 25vh;
}

nav {
    display: flex;
    justify-content: center;
    gap: 30px;
    background-color: rgba(0, 0, 0, 0.6);
    padding: 5px 0;
    position: absolute;
    top: 110px;
    width: 100%;
    height:  5vh;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.5);
}

nav a {
    color: #FABC3F;
    text-decoration: none;
    font-size: 18px;
    padding: 10px 20px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

nav a:hover {
    background-color: #03346E;
}

.container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    width: 100%;
    max-width: 1200px;
    margin: 150px auto 0;
}

.left-panel, .right-panel {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.card, .location-card, .location-form {
    background-color: rgba(0, 0, 0, 0.75);
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.3);
    color: #FABC3F ;
    transition: transform 0.3s, background-color 0.3s;
}

.card h2, .location-form h2 {
    font-size: 24px;
    color: #FABC3F;
    margin-bottom: 20px;
}

.card a, .location-form button {
    background-color: #3498db;
    padding: 10px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    transition: background-color 0.3s;
}

.card a:hover, .location-form button:hover {
    background-color: #03346E;
}

.location-form input[type="text"] {
    width: 80%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: none;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.3);
    font-size: 16px;
}

.location-form button {
    padding: 10px 20px;
    border: none;
    background-color: #2e5cb8;
    cursor: pointer;
}

.location-form button:hover {
    background-color: #0B2F9F;
}

/* Dropdown Styles */
.dropbtn {
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: black;
    min-width: 160px;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 5px;
}

.dropdown-content a {
    color: #FABC3F;
    padding: 12px 16px;
    display: block;
}

.dropdown-content a:hover {
    background-color: #03346E;
}

.dropdown:hover .dropdown-content {
    display: block;
}


    </style>
</head>
<body>
    <header>
        <h1>WEATHER PANEL</h1>
    </header>

    <nav>
        <a href="profile.php">Profile</a>
        <a href="contact.php">Contact Us</a>
        <a href="about_us.php">About Us</a>
        <div class="dropdown">
            <a href="#" class="dropbtn">More</a>
            <div class="dropdown-content">
                <a href="weather_comparison.php">Weather Comparison</a>
                <a href="air_pollution_map.php">Air Pollution</a>
                <a href="weather_forecast.php">Weather Forecast</a>
                <a href="weather_alerts.php">Alerts</a>
            </div>
        </div>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <div class="left-panel">
            <div class="location-card">
                <h2>Current Location</h2>
                <p><?php echo htmlspecialchars($location ? $location : 'Not set'); ?></p>
            </div>

            <div class="location-form">
                <h2>Set Location</h2>
                <form action="user_dashboard.php" method="post">
                    <input type="text" name="location" placeholder="Enter your location" value="<?php echo htmlspecialchars($location); ?>" required>
                    <button type="submit">Update Location</button>
                </form>
                <?php
                if (isset($successMsg)) {
                    echo "<p>$successMsg</p>";
                }
                if (isset($errorMsg)) {
                    echo "<p>$errorMsg</p>";
                }
                ?>
            </div>
        </div>

        <div class="right-panel">
            <div class="card">
                <h2>CHECK WEATHER</h2>
                <a href="display_weather.php">View Weather</a>
            </div>
            <div class="card">
                <h2>SEARCH HISTORY</h2>
                <a href="weather_history.php">View History</a>
            </div>
            <div class="card">
                <h2>LAST 7 DAYS WEATHER</h2>
                <a href="previous_weather.php">View Previous Weather</a>
            </div>
        </div>
    </div>
</body>
</html>

