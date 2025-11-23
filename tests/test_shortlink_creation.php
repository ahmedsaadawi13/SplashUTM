<?php
// FILE: /tests/test_shortlink_creation.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/ShortLinkModel.php';
require_once __DIR__ . '/../app/helpers/ShortCodeHelper.php';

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

echo "Testing short link creation...\n";

try {
    $shortLinkModel = new ShortLinkModel();

    $testData = array(
        'tenant_id' => 1,
        'shortcode' => 'test' . time(),
        'destination_url' => 'https://example.com/test',
        'campaign_id' => null,
        'title' => 'Test Link',
        'tags_json' => '[]',
        'is_active' => 1,
        'expires_at' => null,
        'max_clicks' => null,
        'created_by_user_id' => 1,
        'created_at' => gmdate('Y-m-d H:i:s'),
        'updated_at' => gmdate('Y-m-d H:i:s')
    );

    $linkId = $shortLinkModel->create($testData);

    if ($linkId) {
        echo "✓ Short link created successfully (ID: {$linkId})\n";

        // Clean up
        $shortLinkModel->delete($linkId);
        echo "✓ Test link cleaned up\n";

        exit(0);
    } else {
        echo "✗ Failed to create short link\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Test failed: " . $e->getMessage() . "\n";
    exit(1);
}
