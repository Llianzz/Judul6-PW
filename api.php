<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

$apiKey = "d0aa2d6c4c50585f2903f0ad7fc89b2a"; 

$city = isset($_GET['city']) ? urlencode($_GET['city']) : '';
$lat = isset($_GET['lat']) ? $_GET['lat'] : '';
$lon = isset($_GET['lon']) ? $_GET['lon'] : '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'weather';

if ((empty($city) && (empty($lat) || empty($lon)))) {
    echo json_encode(["error" => "Parameter tidak lengkap"]);
    exit;
}

$baseUrl = "https://api.openweathermap.org/data/2.5/";
if ($mode === 'forecast') {
    $endpoint = "forecast";
} else {
    $endpoint = "weather";
}

if (!empty($lat) && !empty($lon)) {
    $url = "{$baseUrl}{$endpoint}?lat={$lat}&lon={$lon}&appid={$apiKey}&units=metric&lang=id";
} else {
    $url = "{$baseUrl}{$endpoint}?q={$city}&appid={$apiKey}&units=metric&lang=id";
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo $response;
} else {
    http_response_code($httpCode);
    echo json_encode(["error" => "Gagal mengambil data cuaca", "details" => json_decode($response)]);
}
?>