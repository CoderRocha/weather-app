<?php

require __DIR__ . '/vendor/autoload.php';

use coderrocha\Weather\WeatherService;

if ($argc < 2) {
    echo "Please provide a city name. (e.g. php weather.php Miami)\n";
    exit;
}

$city = $argv[1];
echo "Getting weather for {$city}...\n";

$weatherService = new WeatherService();
$weather = $weatherService->getWeather($city);

echo "\n=================================\n";
echo "Weather in {$weather['city']}\n";
echo "=================================\n";
echo "Temperature: {$weather['temperature']}°C\n";
echo "Description: {$weather['description']}\n";
echo "Humidity: {$weather['humidity']}%\n";
echo "=================================\n";