<?php
// FILE: /app/controllers/AnalyticsController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/helpers/AnalyticsHelper.php';
require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/models/ClickModel.php';

class AnalyticsController extends Controller {
    public function sources() {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();
        $analytics = new AnalyticsHelper();

        $dateTo = gmdate('Y-m-d 23:59:59');
        $dateFrom = gmdate('Y-m-d 00:00:00', strtotime('-30 days'));

        $topSources = $analytics->getTopSources($tenantId, 20, $dateFrom, $dateTo);
        $topMediums = $analytics->getTopMediums($tenantId, 20, $dateFrom, $dateTo);

        $this->render('analytics/sources', array(
            'user' => $this->auth->user(),
            'topSources' => $topSources,
            'topMediums' => $topMediums
        ));
    }

    public function campaign($id) {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();

        $campaignModel = new CampaignModel();
        $campaign = $campaignModel->findByTenantAndId($tenantId, $id);

        if (!$campaign) {
            $this->response->notFound();
            return;
        }

        $analytics = new AnalyticsHelper();

        $dateTo = gmdate('Y-m-d 23:59:59');
        $dateFrom = gmdate('Y-m-d 00:00:00', strtotime('-30 days'));

        $stats = $analytics->getCampaignStats($id, $tenantId);
        $timeline = $analytics->getClicksTimeline($tenantId, $dateFrom, $dateTo);

        $shortLinkModel = new ShortLinkModel();
        $links = $shortLinkModel->getWithStats($tenantId, 10, 0, $id);

        $this->render('analytics/campaign', array(
            'user' => $this->auth->user(),
            'campaign' => $campaign,
            'stats' => $stats,
            'timeline' => $timeline,
            'links' => $links
        ));
    }

    public function link($id) {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();

        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByTenantAndId($tenantId, $id);

        if (!$link) {
            $this->response->notFound();
            return;
        }

        $analytics = new AnalyticsHelper();

        $stats = $analytics->getLinkStats($id, $tenantId);

        $clickModel = new ClickModel();
        $recentClicks = $clickModel->findByLink($id, 20);

        $this->render('analytics/link', array(
            'user' => $this->auth->user(),
            'link' => $link,
            'stats' => $stats,
            'recentClicks' => $recentClicks
        ));
    }

    public function export() {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();

        $filters = array(
            'campaign_id' => $this->request->get('campaign_id'),
            'short_link_id' => $this->request->get('short_link_id'),
            'date_from' => $this->request->get('date_from'),
            'date_to' => $this->request->get('date_to'),
            'limit' => 10000
        );

        $clickModel = new ClickModel();
        $clicks = $clickModel->getClicksForExport($tenantId, $filters);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="clicks_export_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        // CSV headers
        fputcsv($output, array(
            'Clicked At',
            'Shortcode',
            'Link Title',
            'Destination URL',
            'Campaign',
            'UTM Source',
            'UTM Medium',
            'UTM Campaign',
            'UTM Term',
            'UTM Content',
            'IP Address',
            'Referer',
            'Device Type',
            'OS',
            'Browser',
            'Country',
            'City',
            'Unique'
        ));

        foreach ($clicks as $click) {
            fputcsv($output, array(
                $click['clicked_at'],
                $click['shortcode'],
                $click['link_title'],
                $click['destination_url'],
                $click['campaign_name'],
                $click['utm_source'],
                $click['utm_medium'],
                $click['utm_campaign'],
                $click['utm_term'],
                $click['utm_content'],
                $click['ip_address'],
                $click['referer'],
                $click['device_type'],
                $click['os_name'],
                $click['browser_name'],
                $click['country_code'],
                $click['city_name'],
                $click['is_unique'] ? 'Yes' : 'No'
            ));
        }

        fclose($output);
        exit;
    }
}
