function fetchWeather() {
    const city = document.getElementById("cityName").value.trim();
    const apiKey = "94bf9276734e6d252afd318157db802a";

    if (city === "") {
        alert("Please enter a city name!");
        return;
    }

    const apiURL =
        `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&appid=${apiKey}`;

    const request = new XMLHttpRequest();
    request.open("GET", apiURL, true);

    request.onload = function () {
        if (request.status === 200) {
            const weatherData = JSON.parse(request.responseText);

            document.getElementById("weatherOutput").innerHTML = `
                <strong>📍 City:</strong> ${weatherData.name}<br>
                <strong>🌡 Temperature:</strong> ${weatherData.main.temp} °C<br>
                <strong>💧 Humidity:</strong> ${weatherData.main.humidity} %<br>
                <strong>☁ Condition:</strong> ${weatherData.weather[0].description}
            `;
        } else {
            document.getElementById("weatherOutput").innerHTML =
                "❌ City not found. Try again!";
        }
    };

    request.send();
}
