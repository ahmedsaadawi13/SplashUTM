<?php
// FILE: /tests/test_utm_builder.php

require_once __DIR__ . '/../app/helpers/UTMHelper.php';

echo "Testing UTM builder...\n";

$baseUrl = 'https://example.com/landing';
$utmParams = array(
    'utm_source' => 'google',
    'utm_medium' => 'cpc',
    'utm_campaign' => 'summer_sale',
    'utm_term' => 'running shoes',
    'utm_content' => 'textlink'
);

$generatedUrl = UTMHelper::buildUrl($baseUrl, $utmParams);

$expectedUrl = 'https://example.com/landing?utm_source=google&utm_medium=cpc&utm_campaign=summer_sale&utm_term=running+shoes&utm_content=textlink';

if (strpos($generatedUrl, 'utm_source=google') !== false &&
    strpos($generatedUrl, 'utm_medium=cpc') !== false &&
    strpos($generatedUrl, 'utm_campaign=summer_sale') !== false) {
    echo "✓ UTM parameters correctly added to URL\n";
    echo "Generated URL: {$generatedUrl}\n";
    exit(0);
} else {
    echo "✗ UTM parameters not correctly added\n";
    echo "Generated URL: {$generatedUrl}\n";
    exit(1);
}
