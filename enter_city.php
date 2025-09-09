<?php
// Start the session
session_start(); // Initialize the session

// Initialize variables
$errorMsg = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['city'])) {
    $city = $_GET['city'];
    
    // Set the location in the session
    $_SESSION['location'] = $city;

    // Redirect to display_weather.php
    header("Location: display_weather.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter City</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f9;
            background-image: url('map.jpg'); /* Corrected filename */
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
    position: relative; /* Allows positioning relative to this container */
    background: rgba(255, 255, 255, 0.7); /* White with 70% opacity */
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* Center the container */
    z-index: 1; /* Ensure the container is above the canvas */
}
   
        h1 {
            text-align: center;
            color: blue;
            font-size: 34px;
        }

        input[type="text"] {
            width: 100%;
            padding:  5px;
            margin: 15px 0;
            border-radius: 5px
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Enter City Name</h1>
        <form action="enter_city.php" method="get">
            <input type="text" name="city" placeholder="City Name" required>
            <button type="submit">Get Weather</button>
        </form>
    </div>

   
</body>
</html>