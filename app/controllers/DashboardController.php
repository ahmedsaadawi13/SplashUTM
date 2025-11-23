<?php
// FILE: /app/controllers/DashboardController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/helpers/AnalyticsHelper.php';
require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/models/ClickModel.php';
require_once dirname(__DIR__) . '/models/TenantSubscriptionModel.php';
require_once dirname(__DIR__) . '/models/TenantUsageModel.php';

class DashboardController extends Controller {
    public function index() {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();
        $analytics = new AnalyticsHelper();

        // Date range: last 30 days
        $dateTo = gmdate('Y-m-d 23:59:59');
        $dateFrom = gmdate('Y-m-d 00:00:00', strtotime('-30 days'));

        // Get global stats
        $globalStats = $analytics->getGlobalStats($tenantId, $dateFrom, $dateTo);

        // Get timeline
        $timeline = $analytics->getClicksTimeline($tenantId, $dateFrom, $dateTo);

        // Get top campaigns
        $topCampaigns = $analytics->getTopCampaigns($tenantId, 5);

        // Get top links
        $topLinks = $analytics->getTopLinks($tenantId, 5);

        // Get device breakdown
        $deviceBreakdown = $analytics->getDeviceBreakdown($tenantId, $dateFrom, $dateTo);

        // Get country breakdown
        $countryBreakdown = $analytics->getCountryBreakdown($tenantId, 10, $dateFrom, $dateTo);

        // Get top sources
        $topSources = $analytics->getTopSources($tenantId, 5, $dateFrom, $dateTo);

        // Get recent clicks
        $clickModel = new ClickModel();
        $recentClicks = $clickModel->getRecentClicks($tenantId, 10);

        // Get subscription info
        $subModel = new TenantSubscriptionModel();
        $subscription = $subModel->getWithPlan($tenantId);

        // Get usage info
        $usageModel = new TenantUsageModel();
        $usage = $usageModel->getUsage($tenantId);

        $this->render('dashboard/index', array(
            'user' => $this->auth->user(),
            'globalStats' => $globalStats,
            'timeline' => $timeline,
            'topCampaigns' => $topCampaigns,
            'topLinks' => $topLinks,
            'deviceBreakdown' => $deviceBreakdown,
            'countryBreakdown' => $countryBreakdown,
            'topSources' => $topSources,
            'recentClicks' => $recentClicks,
            'subscription' => $subscription,
            'usage' => $usage
        ));
    }
}
