<?php
// Прокси для ColorMagic API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Получение и валидация ключевого слова
$keyword = $_GET['keyword'] ?? 'random';
if (strlen($keyword) < 3) $keyword = 'aesthetic';

// Запрос к внешнему API
$url = "https://colormagic.app/api";
$data = json_encode(['keyword' => $keyword, 'count' => 5]);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
    CURLOPT_TIMEOUT => 10
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Обработка ответа или фолбэк
if ($response === false || $httpCode !== 200) {
    $fallback = [];
    for($i=0; $i<5; $i++) {
        $fallback[] = '#' . substr(str_shuffle("0123456789abcdef"), 0, 6);
    }
    echo json_encode(['colors' => $fallback]);
} else {
    $parsed = json_decode($response, true);
    if (isset($parsed['colors'])) {
         echo $response; 
    } else {
        echo json_encode(['colors' => $parsed]);
    }
}
?>