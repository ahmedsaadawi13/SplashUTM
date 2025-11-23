<?php
// FILE: /app/controllers/ApiController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/TenantApiKeyModel.php';
require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/models/TenantUsageModel.php';
require_once dirname(__DIR__) . '/models/TenantSubscriptionModel.php';
require_once dirname(__DIR__) . '/helpers/ShortCodeHelper.php';
require_once dirname(__DIR__) . '/helpers/UTMHelper.php';
require_once dirname(__DIR__) . '/helpers/ValidationHelper.php';

class ApiController extends Controller {
    private $tenant;

    public function __construct() {
        parent::__construct();

        // Authenticate API request
        $apiKey = $this->request->header('X-API-KEY');

        if (!$apiKey) {
            $this->json(array(
                'status' => 'error',
                'message' => 'API key is required',
                'code' => 401
            ), 401);
            exit;
        }

        $apiKeyModel = new TenantApiKeyModel();
        $key = $apiKeyModel->verifyApiKey($apiKey);

        if (!$key) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Invalid API key',
                'code' => 401
            ), 401);
            exit;
        }

        $this->tenant = $key;

        // Increment API calls
        $usageModel = new TenantUsageModel();
        $usageModel->initializeUsage($key['tenant_id']);
        $usageModel->incrementApiCalls($key['tenant_id']);
    }

    public function createLink() {
        if (!$this->request->isPost()) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Method not allowed',
                'code' => 405
            ), 405);
            return;
        }

        $input = $this->request->json();

        if (!$input) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Invalid JSON',
                'code' => 400
            ), 400);
            return;
        }

        $tenantId = $this->tenant['tenant_id'];

        // Check subscription limits
        $subModel = new TenantSubscriptionModel();
        $subscription = $subModel->getWithPlan($tenantId);

        if ($subscription) {
            $usageModel = new TenantUsageModel();
            $usage = $usageModel->getUsage($tenantId);

            if ($usage && $usage['links_count'] >= $subscription['max_links']) {
                $this->json(array(
                    'status' => 'error',
                    'message' => 'Maximum number of links reached for your subscription',
                    'code' => 403
                ), 403);
                return;
            }
        }

        $destinationUrl = isset($input['destination_url']) ? $input['destination_url'] : null;

        // Build URL with UTM params if provided
        if (!empty($input['utm_source']) || !empty($input['utm_medium']) || !empty($input['utm_campaign'])) {
            $utmParams = array(
                'utm_source' => isset($input['utm_source']) ? $input['utm_source'] : null,
                'utm_medium' => isset($input['utm_medium']) ? $input['utm_medium'] : null,
                'utm_campaign' => isset($input['utm_campaign']) ? $input['utm_campaign'] : null,
                'utm_term' => isset($input['utm_term']) ? $input['utm_term'] : null,
                'utm_content' => isset($input['utm_content']) ? $input['utm_content'] : null
            );

            $destinationUrl = UTMHelper::buildUrl($destinationUrl, $utmParams);
        }

        $shortcode = ShortCodeHelper::generateUnique();

        $data = array(
            'tenant_id' => $tenantId,
            'shortcode' => $shortcode,
            'destination_url' => $destinationUrl,
            'campaign_id' => isset($input['campaign_id']) ? $input['campaign_id'] : null,
            'title' => isset($input['title']) ? $input['title'] : 'API Created Link',
            'tags_json' => json_encode(array()),
            'is_active' => 1,
            'expires_at' => isset($input['expires_at']) ? $input['expires_at'] : null,
            'max_clicks' => isset($input['max_clicks']) ? $input['max_clicks'] : null,
            'created_by_user_id' => null
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'destination_url' => 'required|url'
        ));

        if (!$validation['valid']) {
            $this->json(array(
                'status' => 'error',
                'message' => implode(', ', array_map('current', $validation['errors'])),
                'code' => 400
            ), 400);
            return;
        }

        $shortLinkModel = new ShortLinkModel();
        $linkId = $shortLinkModel->create($data);

        // Update usage
        $usageModel = new TenantUsageModel();
        $usageModel->incrementLinks($tenantId);

        $baseUrl = getenv('APP_URL') ?: 'http://localhost';
        $shortUrl = $baseUrl . '/r/' . $shortcode;

        $this->json(array(
            'status' => 'success',
            'short_url' => $shortUrl,
            'shortcode' => $shortcode,
            'link_id' => $linkId
        ), 201);
    }

    public function listLinks() {
        $tenantId = $this->tenant['tenant_id'];
        $page = (int)$this->request->get('page', 1);
        $perPage = (int)$this->request->get('per_page', 20);
        $campaignId = $this->request->get('campaign_id');

        $shortLinkModel = new ShortLinkModel();

        if ($campaignId) {
            $total = $shortLinkModel->count(array('tenant_id' => $tenantId, 'campaign_id' => $campaignId));
            $links = $shortLinkModel->getWithStats($tenantId, $perPage, ($page - 1) * $perPage, $campaignId);
        } else {
            $total = $shortLinkModel->countByTenant($tenantId);
            $links = $shortLinkModel->getWithStats($tenantId, $perPage, ($page - 1) * $perPage);
        }

        $this->json(array(
            'status' => 'success',
            'data' => $links,
            'pagination' => array(
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage)
            )
        ));
    }

    public function getLinkStats($shortcode) {
        $tenantId = $this->tenant['tenant_id'];

        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByShortcode($shortcode);

        if (!$link || $link['tenant_id'] != $tenantId) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Link not found',
                'code' => 404
            ), 404);
            return;
        }

        require_once dirname(__DIR__) . '/helpers/AnalyticsHelper.php';
        $analytics = new AnalyticsHelper();

        $stats = $analytics->getLinkStats($link['id'], $tenantId);

        $this->json(array(
            'status' => 'success',
            'data' => array(
                'shortcode' => $link['shortcode'],
                'title' => $link['title'],
                'destination_url' => $link['destination_url'],
                'created_at' => $link['created_at'],
                'is_active' => $link['is_active'],
                'stats' => $stats
            )
        ));
    }

    public function createCampaign() {
        if (!$this->request->isPost()) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Method not allowed',
                'code' => 405
            ), 405);
            return;
        }

        $input = $this->request->json();

        if (!$input) {
            $this->json(array(
                'status' => 'error',
                'message' => 'Invalid JSON',
                'code' => 400
            ), 400);
            return;
        }

        $data = array(
            'tenant_id' => $this->tenant['tenant_id'],
            'name' => isset($input['name']) ? $input['name'] : null,
            'description' => isset($input['description']) ? $input['description'] : null,
            'default_utm_source' => isset($input['default_utm_source']) ? $input['default_utm_source'] : null,
            'default_utm_medium' => isset($input['default_utm_medium']) ? $input['default_utm_medium'] : null,
            'default_utm_campaign' => isset($input['default_utm_campaign']) ? $input['default_utm_campaign'] : null,
            'default_utm_term' => isset($input['default_utm_term']) ? $input['default_utm_term'] : null,
            'default_utm_content' => isset($input['default_utm_content']) ? $input['default_utm_content'] : null,
            'created_by_user_id' => null
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'name' => 'required|min:3'
        ));

        if (!$validation['valid']) {
            $this->json(array(
                'status' => 'error',
                'message' => implode(', ', array_map('current', $validation['errors'])),
                'code' => 400
            ), 400);
            return;
        }

        $campaignModel = new CampaignModel();
        $campaignId = $campaignModel->create($data);

        $this->json(array(
            'status' => 'success',
            'campaign_id' => $campaignId
        ), 201);
    }
}
