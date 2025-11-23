<?php
// FILE: /app/models/UserModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class UserModel extends Model {
    protected $table = 'users';

    public function create($data) {
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateUser($id, $data) {
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function findByEmail($email) {
        return $this->findOne(array('email' => $email));
    }

    public function findByTenant($tenantId, $limit = null, $offset = null) {
        return $this->findAll(array('tenant_id' => $tenantId), $limit, $offset, 'created_at DESC');
    }

    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = ?";
        $params = array($email);

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        return $this->db->fetchColumn($sql, $params) > 0;
    }

    public function updateLastLogin($userId) {
        $sql = "UPDATE {$this->table} SET last_login_at = ? WHERE id = ?";
        return $this->db->update($sql, array(gmdate('Y-m-d H:i:s'), $userId));
    }

    public function changePassword($userId, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->updateUser($userId, array('password_hash' => $passwordHash));
    }

    public function getByRole($tenantId, $role) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? AND role = ? ORDER BY name";
        return $this->db->fetchAll($sql, array($tenantId, $role));
    }

    public function countByTenant($tenantId) {
        return $this->count(array('tenant_id' => $tenantId));
    }
}
