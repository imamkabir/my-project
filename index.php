<?php
require_once 'config.php';
require_once 'weather.php';

// Initialize Weather Service (OOP - create an object)
$weatherService = new WeatherService(API_KEY, API_BASE_URL);

// Get city from user input or use default
$city = $_GET['city'] ?? DEFAULT_CITY;
$units = $_GET['units'] ?? DEFAULT_UNITS;

// Fetch weather data
$currentWeather = $weatherService->getCurrentWeather($city, $units);
$forecast = $weatherService->getForecast($city, $units);

// Handle errors gracefully
$error = null;
if (!$currentWeather) {
    $error = "Could not fetch weather data for '{$city}'. Please try another city.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Weather Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🌤️ Weather Dashboard</h1>
            <p class="subtitle">Real-time weather data powered by OpenWeatherMap API</p>
        </header>

        <!-- Search Form -->
        <div class="search-box">
            <form method="GET" action="">
                <input 
                    type="text" 
                    name="city" 
                    placeholder="Enter city name..." 
                    value="<?php echo htmlspecialchars($city); ?>"
                    required
                >
                <select name="units">
                    <option value="metric" <?php echo $units === 'metric' ? 'selected' : ''; ?>>°C</option>
                    <option value="imperial" <?php echo $units === 'imperial' ? 'selected' : ''; ?>>°F</option>
                </select>
                <button type="submit">Search</button>
            </form>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($currentWeather): ?>
            <!-- Current Weather -->
            <div class="current-weather">
                <div class="location">
                    <h2><?php echo htmlspecialchars($currentWeather['city']); ?>, <?php echo htmlspecialchars($currentWeather['country']); ?></h2>
                    <p class="date"><?php echo date('l, F j, Y - g:i A'); ?></p>
                </div>

                <div class="weather-main">
                    <div class="weather-icon">
                        <img src="https://openweathermap.org/img/wn/<?php echo $currentWeather['icon']; ?>@4x.png" 
                             alt="<?php echo htmlspecialchars($currentWeather['description']); ?>">
                    </div>
                    <div class="temperature">
                        <span class="temp-value"><?php echo $currentWeather['temperature']; ?>°</span>
                        <span class="temp-unit"><?php echo $units === 'metric' ? 'C' : 'F'; ?></span>
                    </div>
                </div>

                <div class="weather-description">
                    <p><?php echo htmlspecialchars($currentWeather['description']); ?></p>
                    <p class="feels-like">Feels like <?php echo $currentWeather['feels_like']; ?>°</p>
                </div>

                <!-- Weather Details Grid -->
                <div class="weather-details">
                    <div class="detail-card">
                        <span class="detail-icon">💧</span>
                        <span class="detail-label">Humidity</span>
                        <span class="detail-value"><?php echo $currentWeather['humidity']; ?>%</span>
                    </div>
                    <div class="detail-card">
                        <span class="detail-icon">🌡️</span>
                        <span class="detail-label">High / Low</span>
                        <span class="detail-value"><?php echo $currentWeather['temp_max']; ?>° / <?php echo $currentWeather['temp_min']; ?>°</span>
                    </div>
                    <div class="detail-card">
                        <span class="detail-icon">💨</span>
                        <span class="detail-label">Wind Speed</span>
                        <span class="detail-value"><?php echo $currentWeather['wind_speed']; ?> <?php echo $units === 'metric' ? 'm/s' : 'mph'; ?></span>
                    </div>
                    <div class="detail-card">
                        <span class="detail-icon">🔽</span>
                        <span class="detail-label">Pressure</span>
                        <span class="detail-value"><?php echo $currentWeather['pressure']; ?> hPa</span>
                    </div>
                </div>

                <!-- Temperature Conversion Demo (BCMath Feature) -->
                <div class="conversion-demo">
                    <h3>🔄 Precise Temperature Conversion (PHP 8.4 BCMath)</h3>
                    <?php if ($units === 'metric'): ?>
                        <p><?php echo $currentWeather['temperature']; ?>°C = 
                           <?php echo $weatherService->convertTemperature($currentWeather['temperature'], 'C', 'F'); ?>°F</p>
                    <?php else: ?>
                        <p><?php echo $currentWeather['temperature']; ?>°F = 
                           <?php echo $weatherService->convertTemperature($currentWeather['temperature'], 'F', 'C'); ?>°C</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 5-Day Forecast -->
            <?php if ($forecast): ?>
                <div class="forecast-section">
                    <h3>📅 5-Day Forecast</h3>
                    <div class="forecast-grid">
                        <?php foreach ($forecast as $day): ?>
                            <div class="forecast-card">
                                <p class="forecast-date"><?php echo htmlspecialchars($day['date']); ?></p>
                                <img src="https://openweathermap.org/img/wn/<?php echo $day['icon']; ?>@2x.png" 
                                     alt="<?php echo htmlspecialchars($day['description']); ?>">
                                <p class="forecast-temp"><?php echo $day['temp']; ?>°</p>
                                <p class="forecast-desc"><?php echo htmlspecialchars($day['description']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <footer>
            <p>Built with PHP 8.4 | Data from OpenWeatherMap API</p>
        </footer>
    </div>
</body>
</html>
