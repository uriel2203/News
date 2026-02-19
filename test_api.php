<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

$apiKey = 'd6fd0834814e44369deb113d70e88dcd';
$baseUrl = 'https://newsapi.org/v2/top-headlines';

function test($params, $label) {
    global $baseUrl, $apiKey;
    $params['apiKey'] = $apiKey;
    
    $url = $baseUrl . '?' . http_build_query($params);
    echo "Testing $label: $url\n";
    
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, 'LaravelApp');
        $output = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);

        echo "Response Code: " . $info['http_code'] . "\n";

        if ($info['http_code'] === 200) {
            $json = json_decode($output, true);
            echo "Total Results: " . ($json['totalResults'] ?? 'null') . "\n";
        } else {
            echo "Error Response: " . substr($output, 0, 100) . "...\n";
        }
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
    echo "--------------------------------------------------\n";
}

// Test 1: PH with language=en
test(['country' => 'ph', 'language' => 'en'], "PH + EN");

// Test 2: PH without language param
test(['country' => 'ph'], "PH only");

// Test 3: Global (Language=en, No Country, No Category) - Might fail
test(['language' => 'en'], "Global (EN only)");

// Test 4: Global (Language=en, Category=general)
test(['language' => 'en', 'category' => 'general'], "Global (EN + General)");
