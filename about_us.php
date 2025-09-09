<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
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
            text-align: center;
            padding: 20px;
            color: white;
            margin: 0;
            font-size: 38px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            color: #5cb85c;
        }

        p {
            line-height: 1.6;
            color: #ddd;
        }

        ul {
            color: #ddd;
            margin-left: 20px;
        }

        .team {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .team-member {
            margin: 10px;
            text-align: center;
        }

        .team-member img {
            border-radius: 50%;
            width: 100px;
            height: 100px;
        }

        .contact {
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>About Us</h1>
    <div class="container">
        <h2>Our Mission</h2>
        <p>At WeatherWise, our mission is to provide accurate and real-time weather forecasts to help users make informed decisions about their day. We aim to simplify access to weather information by offering detailed forecasts, air quality data, weather alerts, and more.</p>

        <h2>What We Do</h2>
        <p>We offer a comprehensive weather forecasting service that includes:</p>
        <ul>
            <li><strong>Real-Time Weather Updates:</strong> Get the current weather for any city or location.</li>
            <li><strong>Historical Weather Data:</strong> Explore weather patterns over the last few days or months.</li>
            <li><strong>Air Pollution Levels:</strong> Monitor air quality based on key pollution indicators.</li>
            <li><strong>Weather Alerts:</strong> Stay informed about severe weather conditions in your area.</li>
            <li><strong>Weather Comparison:</strong> Compare weather conditions between different cities and regions.</li>
        </ul>

        <h2>Why Choose Us?</h2>
        <p>Our platform is designed for both casual users who need quick weather updates and professionals who require more detailed data.</p>
        <ul>
            <li><strong>Accurate and Reliable:</strong> We use trusted data sources such as OpenWeather ,Weatherapi and VisualCrossing  to ensure our forecasts,current and previous weather , weather comparison ,alerts and airpollution are precise.</li>
            <li><strong>User-Friendly Interface:</strong> Our responsive and intuitive design makes it easy to find the weather information you need.</li>
            <li><strong>Customizable Features:</strong> Tailor your weather preferences, such as units of measurement, to suit your needs.</li>
        </ul>

        <h2>Meet the Team</h2>
        <div class="team">
            <div class="team-member">
                <img src="one.jpg" alt="Team Member 1"> <!-- Replace with actual image path -->
                <p><strong>JUSTINE KURIAKOSE</strong><br>Project Lead</p>
            </div>
            <div class="team-member">
                <img src="one.jpg" alt="Team Member 2"> <!-- Replace with actual image path -->
                <p><strong>KIRAN ALEX</strong><br>Lead Developer</p>
            </div>
           <div class="team-member">
                <img src="one.jpg" alt="Team Member 3"> <!-- Replace with actual image path -->
                <p><strong>ABIN M JOSHY</strong><br>Lead Developer</p>
            </div>
        </div>

        <div class="contact">
            <h2>Contact Us</h2>
            <p>If you have any questions, suggestions, or feedback, feel free to reach out through our <a href="contact.php" style="color: #5cb85c;">Contact Us</a> page. We are always happy to hear from you and continuously improve our services.</p>
        </div>
    </div>
</body>
</html>
