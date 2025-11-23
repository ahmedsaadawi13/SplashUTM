<?php
// FILE: /app/models/CustomDomainModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class CustomDomainModel extends Model {
    protected $table = 'custom_domains';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateDomain($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function findByTenant($tenantId) {
        return $this->findAll(array('tenant_id' => $tenantId), null, null, 'created_at DESC');
    }

    public function findByDomain($domain) {
        return $this->findOne(array('domain' => $domain));
    }

    public function domainExists($domain, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE domain = ?";
        $params = array($domain);

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        return $this->db->fetchColumn($sql, $params) > 0;
    }

    public function countByTenant($tenantId) {
        return $this->count(array('tenant_id' => $tenantId));
    }

    public function verify($id) {
        // In a real implementation, verify DNS records here
        // For now, just mark as verified
        return $this->updateDomain($id, array('is_verified' => 1));
    }
}
