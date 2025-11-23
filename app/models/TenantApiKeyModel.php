<?php
// FILE: /app/models/TenantApiKeyModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class TenantApiKeyModel extends Model {
    protected $table = 'tenant_api_keys';

    public function create($data) {
        if (!isset($data['api_key'])) {
            $data['api_key'] = $this->generateApiKey();
        }

        $data['created_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateKey($id, $data) {
        return $this->update($id, $data);
    }

    public function findByTenant($tenantId) {
        return $this->findAll(array('tenant_id' => $tenantId), null, null, 'created_at DESC');
    }

    public function findByApiKey($apiKey) {
        return $this->findOne(array('api_key' => $apiKey, 'is_active' => 1));
    }

    public function verifyApiKey($apiKey) {
        $key = $this->findByApiKey($apiKey);

        if (!$key) {
            return null;
        }

        return $key;
    }

    public function generateApiKey() {
        return 'sk_' . bin2hex(random_bytes(32));
    }

    public function regenerateKey($id) {
        $newKey = $this->generateApiKey();
        $this->updateKey($id, array('api_key' => $newKey));

        return $newKey;
    }

    public function deactivate($id) {
        return $this->updateKey($id, array('is_active' => 0));
    }

    public function activate($id) {
        return $this->updateKey($id, array('is_active' => 1));
    }
}
