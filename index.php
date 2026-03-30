<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Weather App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>🌤 Weather App</h1>

    <!-- Search Box -->
    <div class="search-box">
        <input type="text" id="city" placeholder="Enter city name...">
        <button onclick="getWeather()">Search</button>
    </div>

    <!-- Weather Result -->
    <div id="result" class="weather-box">
        <p>Enter a city to see weather</p>
    </div>

</div>

<!-- Script -->
<script src="script.js"></script>

</body>
</html>