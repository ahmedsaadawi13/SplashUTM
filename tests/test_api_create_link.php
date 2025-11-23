<?php
// FILE: /tests/test_api_create_link.php

echo "Testing API link creation...\n";

// Note: This test requires the application to be running
$apiKey = 'sk_demo_1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef';
$baseUrl = getenv('APP_URL') ?: 'http://localhost';

$data = array(
    'destination_url' => 'https://example.com/api-test',
    'title' => 'API Test Link',
    'utm_source' => 'api_test',
    'utm_medium' => 'test',
    'utm_campaign' => 'testing'
);

$ch = curl_init($baseUrl . '/api/links/create');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'X-API-KEY: ' . $apiKey
));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 201) {
    $result = json_decode($response, true);

    if (isset($result['status']) && $result['status'] === 'success') {
        echo "✓ API link creation successful\n";
        echo "Short URL: " . $result['short_url'] . "\n";
        echo "Shortcode: " . $result['shortcode'] . "\n";
        exit(0);
    } else {
        echo "✗ API returned unexpected response\n";
        echo "Response: {$response}\n";
        exit(1);
    }
} else {
    echo "✗ API request failed with HTTP code {$httpCode}\n";
    echo "Response: {$response}\n";

    if ($httpCode === 0) {
        echo "Note: Make sure the application is running at {$baseUrl}\n";
    }

    exit(1);
}
