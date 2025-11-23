<?php
// FILE: /app/models/TenantUsageModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class TenantUsageModel extends Model {
    protected $table = 'tenant_usage';

    public function getUsage($tenantId) {
        return $this->findOne(array('tenant_id' => $tenantId));
    }

    public function initializeUsage($tenantId) {
        $existing = $this->getUsage($tenantId);

        if ($existing) {
            return $existing;
        }

        $sql = "INSERT INTO {$this->table} (tenant_id, links_count, clicks_this_month, api_calls_this_month, updated_at) VALUES (?, 0, 0, 0, ?)";
        $this->db->insert($sql, array($tenantId, gmdate('Y-m-d H:i:s')));

        return $this->getUsage($tenantId);
    }

    public function incrementLinks($tenantId) {
        $sql = "UPDATE {$this->table} SET links_count = links_count + 1, updated_at = ? WHERE tenant_id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function decrementLinks($tenantId) {
        $sql = "UPDATE {$this->table} SET links_count = GREATEST(0, links_count - 1), updated_at = ? WHERE tenant_id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function incrementClicks($tenantId) {
        $sql = "UPDATE {$this->table} SET clicks_this_month = clicks_this_month + 1, updated_at = ? WHERE tenant_id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function incrementApiCalls($tenantId) {
        $sql = "UPDATE {$this->table} SET api_calls_this_month = api_calls_this_month + 1, updated_at = ? WHERE tenant_id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function resetMonthlyCounters($tenantId) {
        $sql = "UPDATE {$this->table} SET clicks_this_month = 0, api_calls_this_month = 0, updated_at = ? WHERE tenant_id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function recalculateLinks($tenantId) {
        $sql = "
            UPDATE {$this->table}
            SET links_count = (SELECT COUNT(*) FROM short_links WHERE tenant_id = ? AND is_active = 1),
                updated_at = ?
            WHERE tenant_id = ?
        ";
        return $this->db->update($sql, array($tenantId, gmdate('Y-m-d H:i:s'), $tenantId));
    }
}
