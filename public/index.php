<?php
// FILE: /public/index.php

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Load environment variables
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Autoload core classes
spl_autoload_register(function ($class) {
    $coreFile = dirname(__DIR__) . '/app/core/' . $class . '.php';
    if (file_exists($coreFile)) {
        require_once $coreFile;
    }

    $helperFile = dirname(__DIR__) . '/app/helpers/' . $class . '.php';
    if (file_exists($helperFile)) {
        require_once $helperFile;
    }
});

// Initialize router
$router = new Router();

// Public routes
$router->get('/', function() {
    if (isset($_SESSION['user_id'])) {
        header('Location: /dashboard');
        exit;
    }
    header('Location: /login');
    exit;
});

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/forgot-password', 'AuthController@showForgotPassword');
$router->post('/forgot-password', 'AuthController@forgotPassword');

// Short link redirect (public)
$router->get('/r/{shortcode}', 'RedirectController@redirect');

// Dashboard
$router->get('/dashboard', 'DashboardController@index');

// Campaigns
$router->get('/campaigns', 'CampaignController@index');
$router->get('/campaigns/create', 'CampaignController@create');
$router->post('/campaigns/create', 'CampaignController@store');
$router->get('/campaigns/{id}/edit', 'CampaignController@edit');
$router->post('/campaigns/{id}/edit', 'CampaignController@update');
$router->post('/campaigns/{id}/delete', 'CampaignController@delete');

// Short links
$router->get('/shortlinks', 'ShortLinkController@index');
$router->get('/shortlinks/create', 'ShortLinkController@create');
$router->post('/shortlinks/create', 'ShortLinkController@store');
$router->get('/shortlinks/{id}/edit', 'ShortLinkController@edit');
$router->post('/shortlinks/{id}/edit', 'ShortLinkController@update');
$router->post('/shortlinks/{id}/delete', 'ShortLinkController@delete');

// UTM Builder
$router->get('/utm/builder', 'UTMBuilderController@index');
$router->post('/utm/builder', 'UTMBuilderController@index');
$router->get('/utm/campaign/{id}/defaults', 'UTMBuilderController@loadCampaignDefaults');

// Analytics
$router->get('/analytics/sources', 'AnalyticsController@sources');
$router->get('/analytics/campaign/{id}', 'AnalyticsController@campaign');
$router->get('/analytics/link/{id}', 'AnalyticsController@link');
$router->get('/analytics/export', 'AnalyticsController@export');

// API routes
$router->post('/api/links/create', 'ApiController@createLink');
$router->get('/api/links', 'ApiController@listLinks');
$router->get('/api/links/{shortcode}/stats', 'ApiController@getLinkStats');
$router->post('/api/campaigns/create', 'ApiController@createCampaign');

// Dispatch router
try {
    $router->dispatch();
} catch (Exception $e) {
    http_response_code(500);
    echo 'Error: ' . htmlspecialchars($e->getMessage());
}
