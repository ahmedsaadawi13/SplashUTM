<?php
// FILE: /tests/test_analytics_aggregation.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/helpers/AnalyticsHelper.php';

// Load environment variables
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . '=' . trim($value));
    }
}

echo "Testing analytics aggregation...\n";

try {
    $analytics = new AnalyticsHelper();

    // Test global stats
    $dateTo = gmdate('Y-m-d 23:59:59');
    $dateFrom = gmdate('Y-m-d 00:00:00', strtotime('-30 days'));

    $stats = $analytics->getGlobalStats(1, $dateFrom, $dateTo);

    if (isset($stats['total_clicks']) && isset($stats['unique_clicks'])) {
        echo "✓ Global stats aggregation working\n";
        echo "Total clicks: " . $stats['total_clicks'] . "\n";
        echo "Unique clicks: " . $stats['unique_clicks'] . "\n";
    } else {
        echo "✗ Global stats missing expected fields\n";
        exit(1);
    }

    // Test top sources
    $topSources = $analytics->getTopSources(1, 5, $dateFrom, $dateTo);

    echo "✓ Top sources aggregation working (" . count($topSources) . " sources found)\n";

    // Test device breakdown
    $deviceBreakdown = $analytics->getDeviceBreakdown(1, $dateFrom, $dateTo);

    echo "✓ Device breakdown aggregation working (" . count($deviceBreakdown) . " device types found)\n";

    exit(0);
} catch (Exception $e) {
    echo "✗ Test failed: " . $e->getMessage() . "\n";
    exit(1);
}
