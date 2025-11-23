<?php
// FILE: /app/helpers/AnalyticsHelper.php

class AnalyticsHelper {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getGlobalStats($tenantId, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $sql = "
            SELECT
                COUNT(*) as total_clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks,
                COUNT(DISTINCT short_link_id) as total_links,
                COUNT(DISTINCT campaign_id) as total_campaigns
            FROM clicks
            WHERE tenant_id = ? {$dateCondition}
        ";

        return $this->db->fetchOne($sql, $params);
    }

    public function getClicksTimeline($tenantId, $dateFrom, $dateTo, $groupBy = 'day') {
        $dateFormat = $groupBy === 'hour' ? '%Y-%m-%d %H:00:00' : '%Y-%m-%d';

        $sql = "
            SELECT
                DATE_FORMAT(clicked_at, ?) as period,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ? AND clicked_at >= ? AND clicked_at <= ?
            GROUP BY period
            ORDER BY period
        ";

        return $this->db->fetchAll($sql, array($dateFormat, $tenantId, $dateFrom, $dateTo));
    }

    public function getTopCampaigns($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND c.clicked_at >= ? AND c.clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                cam.id,
                cam.name,
                COUNT(c.id) as clicks,
                COUNT(DISTINCT CASE WHEN c.is_unique = 1 THEN c.id END) as unique_clicks
            FROM campaigns cam
            LEFT JOIN clicks c ON cam.id = c.campaign_id AND c.tenant_id = ?{$dateCondition}
            WHERE cam.tenant_id = ?
            GROUP BY cam.id, cam.name
            ORDER BY clicks DESC
            LIMIT ?
        ";

        array_splice($params, 1, 0, array($tenantId));

        return $this->db->fetchAll($sql, $params);
    }

    public function getTopLinks($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND c.clicked_at >= ? AND c.clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                sl.id,
                sl.shortcode,
                sl.title,
                sl.destination_url,
                COUNT(c.id) as clicks,
                COUNT(DISTINCT CASE WHEN c.is_unique = 1 THEN c.id END) as unique_clicks
            FROM short_links sl
            LEFT JOIN clicks c ON sl.id = c.short_link_id AND c.tenant_id = ?{$dateCondition}
            WHERE sl.tenant_id = ?
            GROUP BY sl.id, sl.shortcode, sl.title, sl.destination_url
            ORDER BY clicks DESC
            LIMIT ?
        ";

        array_splice($params, 1, 0, array($tenantId));

        return $this->db->fetchAll($sql, $params);
    }

    public function getTopSources($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                utm_source,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ? AND utm_source IS NOT NULL AND utm_source != ''{$dateCondition}
            GROUP BY utm_source
            ORDER BY clicks DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, $params);
    }

    public function getTopMediums($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                utm_medium,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ? AND utm_medium IS NOT NULL AND utm_medium != ''{$dateCondition}
            GROUP BY utm_medium
            ORDER BY clicks DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, $params);
    }

    public function getDeviceBreakdown($tenantId, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $sql = "
            SELECT
                device_type,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ?{$dateCondition}
            GROUP BY device_type
            ORDER BY clicks DESC
        ";

        return $this->db->fetchAll($sql, $params);
    }

    public function getCountryBreakdown($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                country_code,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ? AND country_code IS NOT NULL{$dateCondition}
            GROUP BY country_code
            ORDER BY clicks DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, $params);
    }

    public function getBrowserBreakdown($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                browser_name,
                COUNT(*) as clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks
            FROM clicks
            WHERE tenant_id = ?{$dateCondition}
            GROUP BY browser_name
            ORDER BY clicks DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, $params);
    }

    public function getLinkStats($linkId, $tenantId) {
        $sql = "
            SELECT
                COUNT(*) as total_clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks,
                MIN(clicked_at) as first_click,
                MAX(clicked_at) as last_click
            FROM clicks
            WHERE short_link_id = ? AND tenant_id = ?
        ";

        return $this->db->fetchOne($sql, array($linkId, $tenantId));
    }

    public function getCampaignStats($campaignId, $tenantId) {
        $sql = "
            SELECT
                COUNT(*) as total_clicks,
                COUNT(DISTINCT CASE WHEN is_unique = 1 THEN id END) as unique_clicks,
                COUNT(DISTINCT short_link_id) as total_links,
                MIN(clicked_at) as first_click,
                MAX(clicked_at) as last_click
            FROM clicks
            WHERE campaign_id = ? AND tenant_id = ?
        ";

        return $this->db->fetchOne($sql, array($campaignId, $tenantId));
    }

    public function getRefererBreakdown($tenantId, $limit = 10, $dateFrom = null, $dateTo = null) {
        $params = array($tenantId);
        $dateCondition = '';

        if ($dateFrom && $dateTo) {
            $dateCondition = ' AND clicked_at >= ? AND clicked_at <= ?';
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        $params[] = $limit;

        $sql = "
            SELECT
                referer,
                COUNT(*) as clicks
            FROM clicks
            WHERE tenant_id = ? AND referer IS NOT NULL AND referer != ''{$dateCondition}
            GROUP BY referer
            ORDER BY clicks DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, $params);
    }
}
