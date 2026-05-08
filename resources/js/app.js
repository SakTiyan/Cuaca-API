import '../css/style.css';


// METEOCONS
import clearDay from '@meteocons/svg/fill/clear-day.svg';
import cloudy from '@meteocons/svg/fill/cloudy.svg';
import rain from '@meteocons/svg/fill/rain.svg';
import thunderstorms from '@meteocons/svg/fill/thunderstorms.svg';
import fog from '@meteocons/svg/fill/fog.svg';

// WEATHER
const kondisi =
    document.body.dataset.weather;

// MAP
const iconMap = {
    cerah: clearDay,
    berawan: cloudy,
    'berawan tebal': cloudy,
    'sebagian cerah': clearDay,
    hujan: rain,
    'hujan ringan': rain,
    'badai petir': thunderstorms,
    kabut: fog,
};

// SET ICON
const weatherIcon =
    document.getElementById('weatherIcon');

if(weatherIcon){

    weatherIcon.src =
        iconMap[kondisi]
        ?? cloudy;

    weatherIcon.alt = kondisi;
}

// Jam
function updateJam(){

    const now = new Date();

    document.getElementById('jam')
        .innerText =
        now.toLocaleTimeString(
            'id-ID',
            {
                hour12: false
            }
        );
}

setInterval(updateJam, 1000);
updateJam();