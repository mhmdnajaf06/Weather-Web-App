<?php

$apiKey = "a3cd6118f3023fdade1076fc3dd73eb1";

if(isset($_GET['city'])){
    $city = $_GET['city'];

    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if($data["cod"] == 200){

        echo json_encode([
            "city" => $data["name"],
            "temp" => $data["main"]["temp"],
            "feels" => $data["main"]["feels_like"],
            "humidity" => $data["main"]["humidity"],
            "wind" => $data["wind"]["speed"],
            "weather" => $data["weather"][0]["main"],
            "icon" => $data["weather"][0]["icon"]
        ]);

    } else {
        echo json_encode(["error" => "City not found"]);
    }
}