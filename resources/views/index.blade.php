<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cuaca</title>

    @vite('resources/js/app.js')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Space+Grotesk:wght@400;600&display=swap" rel="stylesheet">
</head>

@php
    date_default_timezone_set('Asia/Jakarta');
    $jam = date('H');

    if ($jam >= 4 && $jam < 11) {
        $waktuLabel = 'Pagi';
        $bg = 'pagi.jpg';
        $themeClass = '';
    } elseif ($jam >= 11 && $jam < 15) {
        $waktuLabel = 'Siang';
        $bg = 'siang.webp';
        $themeClass = 'siang';
    } elseif ($jam >= 15 && $jam < 19) {
        $waktuLabel = 'Sore';
        $bg = 'sore.jpg';
        $themeClass = 'sore';
    } else {
        $waktuLabel = 'Malam';
        $bg = 'malam.jpg';
        $themeClass = 'malam';
    }
@endphp

<body
    class="{{ $themeClass }}"
    data-weather="{{ strtolower($cuaca['kondisi'] ?? '') }}"
    style="background-image: url('{{ asset('img/' . $bg) }}')"
>

    {{-- ERROR --}}
    @if(session('error'))
        <div class="error-box">
            <svg
            xmlns="http://www.w3.org/2000/svg"
            width="18"
                height="18"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                >
                <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.67 18h16.66a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z"
                />
            </svg>

            <span>{{ session('error') }}</span>
        </div>
    @endif


    {{-- TOP LEFT --}}
    @if($cuaca)
    <div class="top-left">
        <div class="weather-header">

            <img
                id="weatherIcon"
                class="weather-icon"
                src="{{ $cuaca['icon'] ?? '' }}"
                alt="weather icon"
            >

            <h1 class="temp">
                {{ $cuaca['suhu'] }}<sup>° C</sup>
            </h1>
        </div>

        <div class="meta">
            <h2>{{ $cuaca['kota'] }}</h2>
            <p>{{ $cuaca['kondisi'] }}</p>
        </div>
    </div>
    @endif


    {{-- SEARCH --}}
    <div class="top-center">
        <form action="{{ url('/cuaca') }}" method="GET">

            <input
                type="text"
                name="kota"
                placeholder="Cari kota di Indonesia..."
                value="{{ request('kota') }}"
                autocomplete="off"
            >

        </form>
    </div>


    {{-- TOP RIGHT --}}
    <div class="top-right">
        <div id="jam"></div>
        <small>
            {{ $waktuLabel }} {{ $zonaWaktu }}
        </small>
    </div>


    {{-- BOTTOM --}}
    @if($cuaca)
    <div class="bottom">

        <div class="info-item">
            <small>Angin</small>
            <h3>{{ $cuaca['angin'] }} km/jam</h3>
        </div>

        <div class="info-item">
            <small>Arah Angin</small>
            <h3>{{ $cuaca['arah_angin'] }}</h3>
        </div>

        <div class="info-item">
            <small>Kelembapan</small>
            <h3>{{ $cuaca['humidity'] }}%</h3>
        </div>
    </div>
    @endif

</body>
</html>