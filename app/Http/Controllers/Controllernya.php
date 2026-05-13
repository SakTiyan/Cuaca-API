<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class Controllernya extends Controller
{
    public function index()
    {
        $apiKey = env('API_KEY');
        $kota = trim(request('kota'));

        if (!$kota) {
        $cuaca = null;
        return view('index', [
            'cuaca' => null,
            'zonaWaktu' => 'WIB'
        ]);
    }

        try {

            $geo = Http::get(
                'https://api.openweathermap.org/geo/1.0/direct',
                [
                    'q' => $kota,
                    'appid' => $apiKey,
                ]
            )->json();

            if (empty($geo)) {
                return back()->with('error', 'Kota tidak ditemukan di Indonesia');
            }

            $lokasi = collect($geo)
                ->firstWhere('country', 'ID');

            if (!$lokasi) {
                return back()->with('error', 'Kota tidak ditemukan di Indonesia');
            }

            /*
            |-----------------------------------------
            | WEATHER API
            |-----------------------------------------
            */

            $response = Http::get(
                'https://api.openweathermap.org/data/2.5/weather',
                [
                    'lat' => $lokasi['lat'],
                    'lon' => $lokasi['lon'],
                    'appid' => $apiKey,
                    'units' => 'metric',
                    'lang' => 'en',
                ]
            );

            if (!$response->successful()) {
                return back()->with('error', 'Gagal mengambil data cuaca');
            }

            $data = $response->json();

            /*
            |-----------------------------------------
            | TRANSLATE WEATHER
            |-----------------------------------------
            */

            $translate = [
                'clear sky' => 'Cerah',
                'few clouds' => 'Sebagian cerah',
                'scattered clouds' => 'Berawan',
                'broken clouds' => 'Berawan',
                'overcast clouds' => 'Berawan tebal',
                'light rain' => 'Hujan ringan',
                'moderate rain' => 'Hujan',
                'heavy intensity rain' => 'Hujan lebat',
                'drizzle' => 'Gerimis',
                'thunderstorm' => 'Badai petir',
                'mist' => 'Berkabut',
                'fog' => 'Kabut',
                'haze' => 'Kabut tipis',
            ];

            $iconMap = [
                'clear sky' => 'clear-day',
                'few clouds' => 'partly-cloudy-day',
                'scattered clouds' => 'cloudy',
                'broken clouds' => 'cloudy',
                'overcast clouds' => 'overcast',
                'light rain' => 'rain',
                'moderate rain' => 'rain',
                'heavy intensity rain' => 'extreme-rain',
                'drizzle' => 'drizzle',
                'thunderstorm' => 'thunderstorms',
                'mist' => 'mist',
                'fog' => 'fog',
            ];

            $kondisiApi = strtolower($data['weather'][0]['description']);

            $cuaca = [
                'kota' => $data['name'],
                'suhu' => round($data['main']['temp']),
                'kondisi' => $translate[$kondisiApi] ?? ucfirst($kondisiApi),
                'humidity' => $data['main']['humidity'] ?? 0,
                'angin' => round(($data['wind']['speed'] ?? 0) * 3.6),
                'arah_angin' => [
                    'Utara','Timur Laut','Timur','Tenggara',
                    'Selatan','Barat Daya','Barat','Barat Laut'
                ][round(($data['wind']['deg'] ?? 0) / 45) % 8],
                'presipitasi' => $data['rain']['1h'] ?? 0,
                'icon' => "https://cdn.meteocons.com/latest/svg/fill/" .
                    ($iconMap[$kondisiApi] ?? 'cloudy') . ".svg",
            ];

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengambil data cuaca');
        }

        $timezoneOffset = $data['timezone'] ?? 25200;

        $zonaWaktu = match ($timezoneOffset) {
            28800 => 'WITA',
            32400 => 'WIT',
            default => 'WIB',
        };

        return view('index', compact('cuaca', 'zonaWaktu'));
    }
}