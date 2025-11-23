<?php
// FILE: /app/controllers/ShortLinkController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/models/TenantSubscriptionModel.php';
require_once dirname(__DIR__) . '/models/TenantUsageModel.php';
require_once dirname(__DIR__) . '/models/ActivityLogModel.php';
require_once dirname(__DIR__) . '/helpers/ValidationHelper.php';
require_once dirname(__DIR__) . '/helpers/ShortCodeHelper.php';
require_once dirname(__DIR__) . '/helpers/PaginatorHelper.php';

class ShortLinkController extends Controller {
    public function index() {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();
        $page = (int)$this->request->get('page', 1);
        $perPage = 20;
        $campaignId = $this->request->get('campaign_id');

        $shortLinkModel = new ShortLinkModel();

        if ($campaignId) {
            $total = $shortLinkModel->count(array('tenant_id' => $tenantId, 'campaign_id' => $campaignId));
        } else {
            $total = $shortLinkModel->countByTenant($tenantId);
        }

        $paginator = new PaginatorHelper($total, $perPage, $page);

        $links = $shortLinkModel->getWithStats($tenantId, $paginator->getLimit(), $paginator->getOffset(), $campaignId);

        $campaignModel = new CampaignModel();
        $campaigns = $campaignModel->findByTenant($tenantId);

        $this->render('shortlinks/index', array(
            'user' => $this->auth->user(),
            'links' => $links,
            'campaigns' => $campaigns,
            'paginator' => $paginator,
            'selectedCampaign' => $campaignId,
            'success' => $this->session->flash('success'),
            'error' => $this->session->flash('error')
        ));
    }

    public function create() {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));

        if ($this->request->isPost()) {
            return $this->store();
        }

        $campaignModel = new CampaignModel();
        $campaigns = $campaignModel->findByTenant($this->getCurrentTenantId());

        $this->render('shortlinks/create', array(
            'user' => $this->auth->user(),
            'campaigns' => $campaigns
        ));
    }

    public function store() {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));
        $this->checkCSRF();

        $tenantId = $this->getCurrentTenantId();

        // Check subscription limits
        $subModel = new TenantSubscriptionModel();
        $subscription = $subModel->getWithPlan($tenantId);

        if ($subscription) {
            $usageModel = new TenantUsageModel();
            $usage = $usageModel->getUsage($tenantId);

            if ($usage && $usage['links_count'] >= $subscription['max_links']) {
                $this->session->flash('error', 'Maximum number of links reached for your subscription plan');
                $this->redirect('/shortlinks/create');
                return;
            }
        }

        $customShortcode = $this->request->post('custom_shortcode');

        if ($customShortcode) {
            $shortcode = ShortCodeHelper::sanitize($customShortcode);

            if (!ShortCodeHelper::isValid($shortcode)) {
                $this->session->flash('error', 'Invalid shortcode format. Use 4-12 alphanumeric characters.');
                $this->redirect('/shortlinks/create');
                return;
            }

            $shortLinkModel = new ShortLinkModel();
            if ($shortLinkModel->existsByShortcode($shortcode)) {
                $this->session->flash('error', 'Shortcode already exists. Please choose another.');
                $this->redirect('/shortlinks/create');
                return;
            }
        } else {
            $shortcode = ShortCodeHelper::generateUnique();
        }

        $data = array(
            'tenant_id' => $tenantId,
            'shortcode' => $shortcode,
            'destination_url' => $this->request->post('destination_url'),
            'campaign_id' => $this->request->post('campaign_id') ?: null,
            'title' => $this->request->post('title'),
            'tags_json' => json_encode(array()),
            'is_active' => 1,
            'expires_at' => $this->request->post('expires_at') ?: null,
            'max_clicks' => $this->request->post('max_clicks') ?: null,
            'created_by_user_id' => $this->getCurrentUserId()
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'destination_url' => 'required|url',
            'title' => 'required|min:3|max:255'
        ));

        if (!$validation['valid']) {
            $this->session->flash('error', implode(', ', array_map('current', $validation['errors'])));
            $this->redirect('/shortlinks/create');
            return;
        }

        $shortLinkModel = new ShortLinkModel();
        $linkId = $shortLinkModel->create($data);

        // Update usage
        $usageModel = new TenantUsageModel();
        $usageModel->initializeUsage($tenantId);
        $usageModel->incrementLinks($tenantId);

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $tenantId,
            $this->getCurrentUserId(),
            'short_link',
            $linkId,
            'created',
            "Created short link: {$shortcode}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Short link created successfully');
        $this->redirect('/shortlinks');
    }

    public function edit($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));

        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$link) {
            $this->response->notFound();
            return;
        }

        if ($this->request->isPost()) {
            return $this->update($id);
        }

        $campaignModel = new CampaignModel();
        $campaigns = $campaignModel->findByTenant($this->getCurrentTenantId());

        $this->render('shortlinks/edit', array(
            'user' => $this->auth->user(),
            'link' => $link,
            'campaigns' => $campaigns
        ));
    }

    public function update($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));
        $this->checkCSRF();

        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$link) {
            $this->response->notFound();
            return;
        }

        $data = array(
            'destination_url' => $this->request->post('destination_url'),
            'campaign_id' => $this->request->post('campaign_id') ?: null,
            'title' => $this->request->post('title'),
            'is_active' => $this->request->post('is_active') ? 1 : 0,
            'expires_at' => $this->request->post('expires_at') ?: null,
            'max_clicks' => $this->request->post('max_clicks') ?: null
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'destination_url' => 'required|url',
            'title' => 'required|min:3|max:255'
        ));

        if (!$validation['valid']) {
            $this->session->flash('error', implode(', ', array_map('current', $validation['errors'])));
            $this->redirect('/shortlinks/' . $id . '/edit');
            return;
        }

        $shortLinkModel->updateLink($id, $data);

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $this->getCurrentTenantId(),
            $this->getCurrentUserId(),
            'short_link',
            $id,
            'updated',
            "Updated short link: {$link['shortcode']}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Short link updated successfully');
        $this->redirect('/shortlinks');
    }

    public function delete($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin'));
        $this->checkCSRF();

        $shortLinkModel = new ShortLinkModel();
        $link = $shortLinkModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$link) {
            $this->response->notFound();
            return;
        }

        $shortLinkModel->delete($id);

        // Update usage
        $usageModel = new TenantUsageModel();
        $usageModel->decrementLinks($this->getCurrentTenantId());

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $this->getCurrentTenantId(),
            $this->getCurrentUserId(),
            'short_link',
            $id,
            'deleted',
            "Deleted short link: {$link['shortcode']}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Short link deleted successfully');
        $this->redirect('/shortlinks');
    }
}
