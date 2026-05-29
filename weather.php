<?php 

use Jmtaglelahorra\WeatherApp\WeatherService;

require_once __DIR__ . '/vendor/autoload.php';

$weatherService = new WeatherService();

$city = $argv['1']; // You can change this to any city you want
$weather = $weatherService->getWeather($city);

echo "\n";
echo "Weather in {$weather['city']}:\n";
echo "Temperature: {$weather['temperature']}°C\n";
echo "Description: {$weather['description']}\n";
echo "Humidity: {$weather['humidity']}%\n";
echo "Wind Speed: {$weather['wind_speed']} m/s\n";
echo "\n";