<?php
// FILE: /tests/test_tenant_isolation.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/CampaignModel.php';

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

echo "Testing tenant isolation...\n";

try {
    $campaignModel = new CampaignModel();

    // Get campaigns for tenant 1
    $tenant1Campaigns = $campaignModel->findByTenant(1);

    echo "Found " . count($tenant1Campaigns) . " campaigns for tenant 1\n";

    // Verify all campaigns belong to tenant 1
    $allIsolated = true;
    foreach ($tenant1Campaigns as $campaign) {
        if ($campaign['tenant_id'] != 1) {
            $allIsolated = false;
            echo "✗ Found campaign with wrong tenant_id: {$campaign['tenant_id']}\n";
        }
    }

    if ($allIsolated) {
        echo "✓ Tenant isolation working correctly - all campaigns belong to correct tenant\n";
        exit(0);
    } else {
        echo "✗ Tenant isolation failed\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Test failed: " . $e->getMessage() . "\n";
    exit(1);
}
