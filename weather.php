<?php

require __DIR__ . '/vendor/autoload.php';

use coderrocha\Weather\WeatherService;

if ($argc < 2) {
    echo "Please provide a city name. (e.g. php weather.php Miami)";
    exit;
}

$weatherService = new WeatherService();
$city = $argv[1];
echo "Getting weather for {$city}...";
$weather = $weatherService->getWeather($city);

echo "<br><br>";
echo "City: {$weather['city']}";
echo "<br>Temperature: {$weather['temperature']}";
echo "<br>Description: {$weather['description']}";
echo "<br>Humidity: {$weather['humidity']}";