<?php
// FILE: /app/models/ShortLinkModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class ShortLinkModel extends Model {
    protected $table = 'short_links';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateLink($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function findByShortcode($shortcode) {
        return $this->findOne(array('shortcode' => $shortcode));
    }

    public function existsByShortcode($shortcode) {
        return $this->count(array('shortcode' => $shortcode)) > 0;
    }

    public function findByTenant($tenantId, $limit = null, $offset = null) {
        return $this->findAll(array('tenant_id' => $tenantId), $limit, $offset, 'created_at DESC');
    }

    public function findByTenantAndId($tenantId, $linkId) {
        return $this->findOne(array('tenant_id' => $tenantId, 'id' => $linkId));
    }

    public function findByCampaign($campaignId, $limit = null, $offset = null) {
        return $this->findAll(array('campaign_id' => $campaignId), $limit, $offset, 'created_at DESC');
    }

    public function getWithStats($tenantId, $limit = null, $offset = null, $campaignId = null) {
        $sql = "
            SELECT
                sl.*,
                c.name as campaign_name,
                u.name as creator_name,
                COUNT(DISTINCT cl.id) as click_count,
                COUNT(DISTINCT CASE WHEN cl.is_unique = 1 THEN cl.id END) as unique_clicks
            FROM short_links sl
            LEFT JOIN campaigns c ON sl.campaign_id = c.id
            LEFT JOIN users u ON sl.created_by_user_id = u.id
            LEFT JOIN clicks cl ON sl.id = cl.short_link_id
            WHERE sl.tenant_id = ?
        ";

        $params = array($tenantId);

        if ($campaignId) {
            $sql .= " AND sl.campaign_id = ?";
            $params[] = $campaignId;
        }

        $sql .= " GROUP BY sl.id ORDER BY sl.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function countByTenant($tenantId) {
        return $this->count(array('tenant_id' => $tenantId));
    }

    public function countActiveByt($tenantId) {
        return $this->count(array('tenant_id' => $tenantId, 'is_active' => 1));
    }

    public function search($tenantId, $keyword, $limit = null, $offset = null) {
        $sql = "
            SELECT * FROM {$this->table}
            WHERE tenant_id = ? AND (title LIKE ? OR shortcode LIKE ? OR destination_url LIKE ?)
            ORDER BY created_at DESC
        ";

        $params = array($tenantId, "%{$keyword}%", "%{$keyword}%", "%{$keyword}%");

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function incrementClicks($linkId) {
        // This is handled in clicks table, but we could cache it here if needed
        return true;
    }

    public function isExpired($link) {
        if (!$link['expires_at']) {
            return false;
        }

        return strtotime($link['expires_at']) < time();
    }

    public function hasReachedMaxClicks($link) {
        if (!$link['max_clicks']) {
            return false;
        }

        require_once dirname(__DIR__) . '/models/ClickModel.php';
        $clickModel = new ClickModel();

        $clickCount = $clickModel->countByLink($link['id']);

        return $clickCount >= $link['max_clicks'];
    }

    public function canBeUsed($link) {
        if (!$link['is_active']) {
            return false;
        }

        if ($this->isExpired($link)) {
            return false;
        }

        if ($this->hasReachedMaxClicks($link)) {
            return false;
        }

        return true;
    }
}
