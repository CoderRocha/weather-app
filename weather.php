<?php

require __DIR__ . '/vendor/autoload.php';

use coderrocha\Weather\WeatherService;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if ($argc < 2) {
    echo "Please provide a city name. (e.g. php weather.php Miami)\n";
    exit;
}

$city = $argv[1];
echo "Getting weather for {$city}...\n";

$weatherService = new WeatherService();
$weather = $weatherService->getWeather($city);

echo "\nWeather in {$weather['city']}\n";
echo "Temperature: {$weather['temperature']}°C\n";
echo "Description: {$weather['description']}\n";
echo "Humidity: {$weather['humidity']}%\n";