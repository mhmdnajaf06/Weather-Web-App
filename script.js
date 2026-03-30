function getWeather() {

    let city = document.getElementById("city").value;

    if(city === ""){
        alert("Enter city name");
        return;
    }

    fetch("fetch.php?city=" + city)
    .then(res => res.json())
    .then(data => {

        if(data.error){
            document.getElementById("result").innerHTML = "<p>City not found ❌</p>";
            return;
        }

        let now = new Date();
        let time = now.toLocaleTimeString();
        let date = now.toDateString();

        let weatherType = data.weather;

        document.getElementById("result").innerHTML = `
            <h2>${data.city}</h2>
            <p>${date} | ${time}</p>

            <img src="https://openweathermap.org/img/wn/${data.icon}@2x.png">

            <p class="temp">${data.temp}°C</p>
            <p>${weatherType}</p>

            <div class="details">
                <div>Feels: ${data.feels}°C</div>
                <div>Humidity: ${data.humidity}%</div>
            </div>

            <div class="details">
                <div>Wind: ${data.wind} m/s</div>
                <div>Status: ${weatherType}</div>
            </div>
        `;
    });
}