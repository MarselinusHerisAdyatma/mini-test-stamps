<?php
$apiKey = "24e8dbcb330e03796ecdc03f517b129b";
$city = "Jakarta";
$url = "https://api.openweathermap.org/data/2.5/forecast?q={$city}&appid={$apiKey}&units=metric";

$response = file_get_contents($url);
$data = json_decode($response, true);

echo "Weather Forecast for Jakarta (Next 5 Days):\n\n";

$dates = [];
foreach ($data['list'] as $forecast) {
    $date = date('Y-m-d', strtotime($forecast['dt_txt']));
    if (!in_array($date, $dates)) {
        $dates[] = $date;
        $temp = $forecast['main']['temp'];
        $desc = ucfirst($forecast['weather'][0]['description']);
        echo "{$date}: {$temp}°C, {$desc}\n";
        if (count($dates) >= 5) break;
    }
}