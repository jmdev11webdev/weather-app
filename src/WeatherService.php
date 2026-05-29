<?php

namespace Jmtaglelahorra\WeatherApp;
use GuzzleHttp\Client;

class WeatherService
{
    private Client $client;

    public function __construct(
        private readonly string $apiKey = "407326604a68cd4466c8221b19705ac1",
        private readonly string $apiUrl = "https://api.openweathermap.org/data/2.5/weather"
    )
    {
        // Initialize any necessary resources or configurations here
        $this->client = new Client();
    }
    public function getWeather(string $city): array 
    {
        // Simulate fetching weather data for the given location
        $response = $this->client->get($this->apiUrl, [
            'query' => [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric',
            ]
        ]);

        $weatherData = json_decode($response->getBody()->getContents(), true);
        // return $weatherData; or

        return [
            'city' => $weatherData['name'],
            'temperature' => $weatherData['main']['temp'],
            'description' => $weatherData['weather'][0]['description'],
            'humidity' => $weatherData['main']['humidity'],
            'wind_speed' => $weatherData['wind']['speed'],
        ];
    }
}