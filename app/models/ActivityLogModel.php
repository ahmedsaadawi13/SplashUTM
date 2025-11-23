<?php
// FILE: /app/models/ActivityLogModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class ActivityLogModel extends Model {
    protected $table = 'activity_logs';

    public function log($tenantId, $userId, $entityType, $entityId, $action, $description, $ipAddress = null, $userAgent = null) {
        $data = array(
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'created_at' => gmdate('Y-m-d H:i:s')
        );

        return $this->insert($data);
    }

    public function findByTenant($tenantId, $limit = null, $offset = null) {
        return $this->findAll(array('tenant_id' => $tenantId), $limit, $offset, 'created_at DESC');
    }

    public function findByUser($userId, $limit = null, $offset = null) {
        return $this->findAll(array('user_id' => $userId), $limit, $offset, 'created_at DESC');
    }

    public function findByEntity($entityType, $entityId, $limit = null, $offset = null) {
        return $this->findAll(
            array('entity_type' => $entityType, 'entity_id' => $entityId),
            $limit,
            $offset,
            'created_at DESC'
        );
    }

    public function getRecentLogs($tenantId, $limit = 50) {
        $sql = "
            SELECT
                al.*,
                u.name as user_name,
                u.email as user_email
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.id
            WHERE al.tenant_id = ?
            ORDER BY al.created_at DESC
            LIMIT ?
        ";

        return $this->db->fetchAll($sql, array($tenantId, $limit));
    }

    public function deleteOlderThan($days) {
        $sql = "DELETE FROM {$this->table} WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
        return $this->db->delete($sql, array($days));
    }
}
