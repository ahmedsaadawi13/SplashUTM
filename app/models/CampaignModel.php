<?php
// FILE: /app/models/CampaignModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class CampaignModel extends Model {
    protected $table = 'campaigns';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateCampaign($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function findByTenant($tenantId, $limit = null, $offset = null) {
        return $this->findAll(array('tenant_id' => $tenantId), $limit, $offset, 'created_at DESC');
    }

    public function findByTenantAndId($tenantId, $campaignId) {
        return $this->findOne(array('tenant_id' => $tenantId, 'id' => $campaignId));
    }

    public function getWithStats($tenantId, $limit = null, $offset = null) {
        $sql = "
            SELECT
                c.*,
                u.name as creator_name,
                COUNT(DISTINCT sl.id) as link_count,
                COUNT(DISTINCT cl.id) as click_count
            FROM campaigns c
            LEFT JOIN users u ON c.created_by_user_id = u.id
            LEFT JOIN short_links sl ON c.id = sl.campaign_id
            LEFT JOIN clicks cl ON c.id = cl.campaign_id
            WHERE c.tenant_id = ?
            GROUP BY c.id
            ORDER BY c.created_at DESC
        ";

        $params = array($tenantId);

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

    public function search($tenantId, $keyword, $limit = null, $offset = null) {
        $sql = "
            SELECT * FROM {$this->table}
            WHERE tenant_id = ? AND (name LIKE ? OR description LIKE ?)
            ORDER BY created_at DESC
        ";

        $params = array($tenantId, "%{$keyword}%", "%{$keyword}%");

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql, $params);
    }
}
