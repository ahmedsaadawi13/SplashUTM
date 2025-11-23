<?php
// FILE: /app/models/TenantModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class TenantModel extends Model {
    protected $table = 'tenants';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateTenant($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function findByDomain($domain) {
        return $this->findOne(array('domain' => $domain));
    }

    public function getAllActive() {
        return $this->findAll(array('status' => 'active'));
    }

    public function getAllWithStats($limit = null, $offset = null) {
        $sql = "
            SELECT
                t.*,
                COUNT(DISTINCT u.id) as user_count,
                COUNT(DISTINCT sl.id) as link_count,
                COUNT(DISTINCT c.id) as click_count
            FROM tenants t
            LEFT JOIN users u ON t.id = u.tenant_id
            LEFT JOIN short_links sl ON t.id = sl.tenant_id
            LEFT JOIN clicks c ON t.id = c.tenant_id
            GROUP BY t.id
            ORDER BY t.created_at DESC
        ";

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql);
    }
}
