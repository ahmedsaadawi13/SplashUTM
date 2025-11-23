<?php
// FILE: /app/controllers/RedirectController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
require_once dirname(__DIR__) . '/models/ClickModel.php';
require_once dirname(__DIR__) . '/models/TenantUsageModel.php';
require_once dirname(__DIR__) . '/models/TenantSubscriptionModel.php';
require_once dirname(__DIR__) . '/helpers/DeviceDetectorHelper.php';
require_once dirname(__DIR__) . '/helpers/GeoIPHelper.php';
require_once dirname(__DIR__) . '/helpers/UTMHelper.php';

class RedirectController extends Controller {
    public function redirect($shortcode) {
        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByShortcode($shortcode);

        if (!$link) {
            $this->response->notFound('Short link not found');
            return;
        }

        // Check if link can be used
        if (!$shortLinkModel->canBeUsed($link)) {
            $this->response->notFound('This link is no longer available');
            return;
        }

        // Check subscription limits
        $subModel = new TenantSubscriptionModel();
        $subscription = $subModel->getWithPlan($link['tenant_id']);

        if ($subscription) {
            $usageModel = new TenantUsageModel();
            $usage = $usageModel->getUsage($link['tenant_id']);

            if ($usage && $usage['clicks_this_month'] >= $subscription['max_clicks_per_month']) {
                // Exceeded quota - still redirect but don't track
                header('Location: ' . $link['destination_url'], true, 302);
                exit;
            }
        }

        // Track click
        $this->trackClick($link);

        // Redirect
        header('Location: ' . $link['destination_url'], true, 302);
        exit;
    }

    private function trackClick($link) {
        $request = new Request();

        // Detect device info
        $userAgent = $request->userAgent();
        $deviceInfo = DeviceDetectorHelper::detect($userAgent);

        // Get geo info
        $ip = $request->ip();
        $geoInfo = GeoIPHelper::lookup($ip);

        // Parse UTM params from destination URL
        $utmParams = UTMHelper::parseUtmParams($link['destination_url']);

        $clickData = array(
            'tenant_id' => $link['tenant_id'],
            'short_link_id' => $link['id'],
            'campaign_id' => $link['campaign_id'],
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'referer' => $request->referer(),
            'device_type' => $deviceInfo['device_type'],
            'os_name' => $deviceInfo['os_name'],
            'browser_name' => $deviceInfo['browser_name'],
            'country_code' => $geoInfo['country_code'],
            'city_name' => $geoInfo['city_name'],
            'utm_source' => $utmParams['utm_source'],
            'utm_medium' => $utmParams['utm_medium'],
            'utm_campaign' => $utmParams['utm_campaign'],
            'utm_term' => $utmParams['utm_term'],
            'utm_content' => $utmParams['utm_content']
        );

        $clickModel = new ClickModel();
        $clickModel->recordClick($clickData);

        // Update tenant usage
        $usageModel = new TenantUsageModel();
        $usageModel->initializeUsage($link['tenant_id']);
        $usageModel->incrementClicks($link['tenant_id']);
    }
}
