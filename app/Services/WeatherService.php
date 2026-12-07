<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    public static function getWeatherData($city)
    {
        $apiKey = env('WEATHER_API_KEY');
        if (!$apiKey) {
            return null;
        }

        try {
            // Menggunakan Laravel HTTP Client dengan timeout 5 detik
            $response = Http::timeout(5)->get("https://api.openweathermap.org/data/2.5/weather", [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric'
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            // Penanganan error response
            Log::warning("Gagal mengambil data cuaca: " . $response->body());
            return null;

        } catch (\Exception $e) {
            // Penanganan timeout dan data kosong/koneksi[cite: 11]
            Log::error("Exception saat memanggil Weather API: " . $e->getMessage());
            return null;
        }
    }
}