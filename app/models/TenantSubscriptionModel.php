<?php
// FILE: /app/models/TenantSubscriptionModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class TenantSubscriptionModel extends Model {
    protected $table = 'tenant_subscriptions';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateSubscription($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function getActiveSub($tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? AND status IN ('active', 'trialing') ORDER BY created_at DESC LIMIT 1";
        return $this->db->fetchOne($sql, array($tenantId));
    }

    public function getWithPlan($tenantId) {
        $sql = "
            SELECT ts.*, p.name as plan_name, p.max_links, p.max_clicks_per_month,
                   p.max_custom_domains, p.max_users, p.features_json
            FROM {$this->table} ts
            JOIN plans p ON ts.plan_id = p.id
            WHERE ts.tenant_id = ? AND ts.status IN ('active', 'trialing')
            ORDER BY ts.created_at DESC
            LIMIT 1
        ";

        return $this->db->fetchOne($sql, array($tenantId));
    }

    public function cancelSubscription($tenantId) {
        $sql = "UPDATE {$this->table} SET status = 'canceled', updated_at = ? WHERE tenant_id = ? AND status IN ('active', 'trialing')";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $tenantId));
    }

    public function renewSubscription($tenantId, $newRenewalDate) {
        $sql = "UPDATE {$this->table} SET renewal_date = ?, updated_at = ? WHERE tenant_id = ? AND status = 'active'";
        return $this->db->update($sql, array($newRenewalDate, gmdate('Y-m-d H:i:s'), $tenantId));
    }
}
