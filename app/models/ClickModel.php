<?php
// FILE: /app/models/ClickModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class ClickModel extends Model {
    protected $table = 'clicks';

    public function recordClick($data) {
        $data['clicked_at'] = gmdate('Y-m-d H:i:s');
        $data['created_at'] = gmdate('Y-m-d H:i:s');

        // Determine if unique
        $data['is_unique'] = $this->isUniqueClick($data['short_link_id'], $data['ip_address'], $data['user_agent']) ? 1 : 0;

        return $this->insert($data);
    }

    private function isUniqueClick($shortLinkId, $ip, $userAgent) {
        // Consider unique if no click from same IP + UA in last 24 hours
        $sql = "
            SELECT COUNT(*) FROM {$this->table}
            WHERE short_link_id = ? AND ip_address = ? AND user_agent = ?
            AND clicked_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ";

        return $this->db->fetchColumn($sql, array($shortLinkId, $ip, $userAgent)) == 0;
    }

    public function countByLink($linkId) {
        return $this->count(array('short_link_id' => $linkId));
    }

    public function countByCampaign($campaignId) {
        return $this->count(array('campaign_id' => $campaignId));
    }

    public function findByLink($linkId, $limit = null, $offset = null) {
        return $this->findAll(array('short_link_id' => $linkId), $limit, $offset, 'clicked_at DESC');
    }

    public function findByCampaign($campaignId, $limit = null, $offset = null) {
        return $this->findAll(array('campaign_id' => $campaignId), $limit, $offset, 'clicked_at DESC');
    }

    public function findByTenant($tenantId, $limit = null, $offset = null) {
        return $this->findAll(array('tenant_id' => $tenantId), $limit, $offset, 'clicked_at DESC');
    }

    public function getRecentClicks($tenantId, $limit = 20) {
        $sql = "
            SELECT
                c.*,
                sl.shortcode,
                sl.title as link_title,
                cam.name as campaign_name
            FROM clicks c
            LEFT JOIN short_links sl ON c.short_link_id = sl.id
            LEFT JOIN campaigns cam ON c.campaign_id = cam.id
            WHERE c.tenant_id = ?
            ORDER BY c.clicked_at DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, array($tenantId, $limit));
    }

    public function deleteByLink($linkId) {
        return $this->deleteWhere(array('short_link_id' => $linkId));
    }

    public function deleteByCampaign($campaignId) {
        return $this->deleteWhere(array('campaign_id' => $campaignId));
    }

    public function getClicksForExport($tenantId, $filters = array()) {
        $sql = "
            SELECT
                c.clicked_at,
                sl.shortcode,
                sl.title as link_title,
                sl.destination_url,
                cam.name as campaign_name,
                c.utm_source,
                c.utm_medium,
                c.utm_campaign,
                c.utm_term,
                c.utm_content,
                c.ip_address,
                c.referer,
                c.device_type,
                c.os_name,
                c.browser_name,
                c.country_code,
                c.city_name,
                c.is_unique
            FROM clicks c
            LEFT JOIN short_links sl ON c.short_link_id = sl.id
            LEFT JOIN campaigns cam ON c.campaign_id = cam.id
            WHERE c.tenant_id = ?
        ";

        $params = array($tenantId);

        if (!empty($filters['campaign_id'])) {
            $sql .= " AND c.campaign_id = ?";
            $params[] = $filters['campaign_id'];
        }

        if (!empty($filters['short_link_id'])) {
            $sql .= " AND c.short_link_id = ?";
            $params[] = $filters['short_link_id'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND c.clicked_at >= ?";
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND c.clicked_at <= ?";
            $params[] = $filters['date_to'];
        }

        $sql .= " ORDER BY c.clicked_at DESC";

        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }

        return $this->db->fetchAll($sql, $params);
    }
}
