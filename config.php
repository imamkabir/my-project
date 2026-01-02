<?php
/**
 * Configuration File
 * Purpose: Store API credentials and settings securely
 */

// API Configuration and i used define so its constant so it dosent change 
define('API_KEY', '93730960a2657b1a27f632a0eb340ecf'); // Replace with your OpenWeatherMap API key
define('API_BASE_URL', 'https://api.openweathermap.org/data/2.5/');

// Default Settings same here 
define('DEFAULT_CITY', 'London');
define('DEFAULT_UNITS', 'metric'); // metric = Celsius, imperial = Fahrenheit

// Timezone when a user isits the site this is the first thing they see 
date_default_timezone_set('UTC');
