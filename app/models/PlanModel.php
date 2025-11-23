<?php
// FILE: /app/models/PlanModel.php

require_once dirname(__DIR__) . '/core/Model.php';

class PlanModel extends Model {
    protected $table = 'plans';

    public function create($data) {
        $data['created_at'] = gmdate('Y-m-d H:i:s');
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updatePlan($id, $data) {
        $data['updated_at'] = gmdate('Y-m-d H:i:s');

        return $this->update($id, $data);
    }

    public function getAllActive() {
        return $this->findAll(array('is_active' => 1), null, null, 'price ASC');
    }

    public function getFeatures($planId) {
        $plan = $this->findById($planId);

        if (!$plan || !$plan['features_json']) {
            return array();
        }

        return json_decode($plan['features_json'], true);
    }

    public function hasFeature($planId, $feature) {
        $features = $this->getFeatures($planId);

        return isset($features[$feature]) && $features[$feature];
    }
}
