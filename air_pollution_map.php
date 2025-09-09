<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Quality Check</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            background-image: url('pollution.jpg');
            display: flex;
           background-size: cover;
            height: 100vh;
            overflow: hidden;
        }

        .left-section {
            width: 50%;
            padding: 30px;
            background-color: white; /* Changed container background to white */
            border-right: 2px solid #ddd;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            color: black; /* Set all text color to black */
        }

        .header-container {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Aligns items to the left */
            margin-bottom: 20px;
        }

        .home-button {
            font-size: 16px;
            color: white;
            background-color: #3498db;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
            margin-right: 20px; /* Space between the button and heading */
        }

        .home-button:hover {
            background-color: #2980b9;
        }

        .header-container h1 {
            color: black; /* Set heading text color to black */
            margin: 0;
            font-size: 36px; /* Increased heading size */
        }

        .input-container {
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            width: calc(100% - 22px);
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
        }

        button {
            padding: 10px;
            width: 20%;
            border: none;
            background-color: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #2980b9;
        }

        .result {
            margin-top: 20px;
            text-align: left;
        }

        .result h2 {
            font-size: 24px;
            color: black; /* Set result heading text color to black */
        }

        .result h3 {
            font-size: 18px;
            color: #333; /* Set subheading text color */
        }

        .info-section {
            margin-top: 20px;
            text-align: left;
        }

        .info-section h4 {
            font-size: 20px;
            color: black; /* Set info section heading text color to black */
            margin-bottom: 10px;
        }

        .info-section p {
            font-size: 16px;
            color: black; /* Set paragraph text color to black */
            line-height: 1.6;
        }

        #map {
            width: 50%;
            height: 100vh;
        }
    </style>

</head>
<body>
    <div class="left-section">
        <div class="header-container">
            <button class="home-button" onclick="window.location.href='user_dashboard.php'">Home</button>
            <h1>Air Quality Check</h1>
        </div>
        <div class="input-container">
            <label for="city">City Name:</label>
            <input type="text" id="city" placeholder="Enter city name">
            <button id="check-btn">Check Air Quality</button>
        </div>
        <div class="result">
            <h2>Air Quality Index (AQI): <span id="aqi">-</span></h2>
            <h3 id="status"></h3>
            <div class="info-section">
                <h4>Location Details:</h4>
                <p id="location"></p>
                <h4>Gases:</h4>
                <p id="gases"></p>
            </div>
        </div>
    </div>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let map;
        let marker;

        document.getElementById('check-btn').addEventListener('click', () => {
            const city = document.getElementById('city').value;

            if (city) {
                getAirQuality(city);
            } else {
                alert('Please enter a city name');
            }
        });

        function getAirQuality(city) {
            const apiKey = '390d822c526161df6e68874743de5784';
            const geocodeUrl = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}`;
            
            fetch(geocodeUrl)
                .then(response => response.json())
                .then(data => {
                    const lat = data.coord.lat;
                    const lon = data.coord.lon;

                    const airQualityUrl = `https://api.openweathermap.org/data/2.5/air_pollution?lat=${lat}&lon=${lon}&appid=${apiKey}`;
                    
                    fetch(airQualityUrl)
                        .then(response => response.json())
                        .then(data => {
                            const aqi = data.list[0].main.aqi;
                            document.getElementById('aqi').textContent = aqi;
                            document.getElementById('status').textContent = getAQIStatus(aqi);

                            document.getElementById('location').innerHTML = `
                                Latitude: <strong>${lat}</strong><br>
                                Longitude: <strong>${lon}</strong>
                            `;

                            const gases = data.list[0].components;
                            document.getElementById('gases').innerHTML = `
                                <strong>CO (Carbon Monoxide):</strong> ${gases.co} µg/m³<br>
                                <strong>NO (Nitric Oxide):</strong> ${gases.no} µg/m³<br>
                                <strong>NO2 (Nitrogen Dioxide):</strong> ${gases.no2} µg/m³<br>
                                <strong>O3 (Ozone):</strong> ${gases.o3} µg/m³<br>
                                <strong>SO2 (Sulfur Dioxide):</strong> ${gases.so2} µg/m³<br>
                                <strong>PM2.5 (Particulate Matter < 2.5 µm):</strong> ${gases.pm2_5} µg/m³<br>
                                <strong>PM10 (Particulate Matter < 10 µm):</strong> ${gases.pm10} µg/m³<br>
                                <strong>NH3 (Ammonia):</strong> ${gases.nh3} µg/m³
                            `;

                            // Initialize map if not already initialized
                            if (!map) {
                                map = L.map('map').setView([lat, lon], 13);

                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                }).addTo(map);
                            } else {
                                // Update the map view and marker
                                map.setView([lat, lon], 13);
                            }

                            // Remove the previous marker if it exists
                            if (marker) {
                                map.removeLayer(marker);
                            }

                            // Add new marker
                            marker = L.marker([lat, lon]).addTo(map)
                                .bindPopup(`<b>${city}</b><br>Latitude: ${lat}<br>Longitude: ${lon}`)
                                .openPopup();
                        })
                        .catch(error => {
                            console.error('Error fetching air quality data:', error);
                            alert('Could not retrieve air quality data. Please try again.');
                        });
                })
                .catch(error => {
                    console.error('Error fetching city coordinates:', error);
                    alert('Could not retrieve city coordinates. Please try again.');
                });
        }

        function getAQIStatus(aqi) {
            if (aqi === 1) return 'Good';
            if (aqi === 2) return 'Fair';
            if (aqi === 3) return 'Moderate';
            if (aqi === 4) return 'Poor';
            if (aqi === 5) return 'Very Poor';
            return 'Unknown';
        }
    </script>
</body>
</html>
