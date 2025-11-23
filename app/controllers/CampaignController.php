<?php
// FILE: /app/controllers/CampaignController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/models/ActivityLogModel.php';
require_once dirname(__DIR__) . '/helpers/ValidationHelper.php';
require_once dirname(__DIR__) . '/helpers/PaginatorHelper.php';

class CampaignController extends Controller {
    public function index() {
        $this->requireAuth();

        $tenantId = $this->getCurrentTenantId();
        $page = (int)$this->request->get('page', 1);
        $perPage = 20;

        $campaignModel = new CampaignModel();
        $total = $campaignModel->countByTenant($tenantId);

        $paginator = new PaginatorHelper($total, $perPage, $page);

        $campaigns = $campaignModel->getWithStats($tenantId, $paginator->getLimit(), $paginator->getOffset());

        $this->render('campaigns/index', array(
            'user' => $this->auth->user(),
            'campaigns' => $campaigns,
            'paginator' => $paginator,
            'success' => $this->session->flash('success'),
            'error' => $this->session->flash('error')
        ));
    }

    public function create() {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));

        if ($this->request->isPost()) {
            return $this->store();
        }

        $this->render('campaigns/create', array(
            'user' => $this->auth->user()
        ));
    }

    public function store() {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));
        $this->checkCSRF();

        $data = array(
            'tenant_id' => $this->getCurrentTenantId(),
            'name' => $this->request->post('name'),
            'description' => $this->request->post('description'),
            'default_utm_source' => $this->request->post('default_utm_source'),
            'default_utm_medium' => $this->request->post('default_utm_medium'),
            'default_utm_campaign' => $this->request->post('default_utm_campaign'),
            'default_utm_term' => $this->request->post('default_utm_term'),
            'default_utm_content' => $this->request->post('default_utm_content'),
            'created_by_user_id' => $this->getCurrentUserId()
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'name' => 'required|min:3|max:255',
            'default_utm_source' => 'required|min:2',
            'default_utm_medium' => 'required|min:2',
            'default_utm_campaign' => 'required|min:2'
        ));

        if (!$validation['valid']) {
            $this->session->flash('error', implode(', ', array_map('current', $validation['errors'])));
            $this->redirect('/campaigns/create');
            return;
        }

        $campaignModel = new CampaignModel();
        $campaignId = $campaignModel->create($data);

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $data['tenant_id'],
            $this->getCurrentUserId(),
            'campaign',
            $campaignId,
            'created',
            "Created campaign: {$data['name']}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Campaign created successfully');
        $this->redirect('/campaigns');
    }

    public function edit($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));

        $campaignModel = new CampaignModel();
        $campaign = $campaignModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$campaign) {
            $this->response->notFound();
            return;
        }

        if ($this->request->isPost()) {
            return $this->update($id);
        }

        $this->render('campaigns/edit', array(
            'user' => $this->auth->user(),
            'campaign' => $campaign
        ));
    }

    public function update($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin', 'marketer'));
        $this->checkCSRF();

        $campaignModel = new CampaignModel();
        $campaign = $campaignModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$campaign) {
            $this->response->notFound();
            return;
        }

        $data = array(
            'name' => $this->request->post('name'),
            'description' => $this->request->post('description'),
            'default_utm_source' => $this->request->post('default_utm_source'),
            'default_utm_medium' => $this->request->post('default_utm_medium'),
            'default_utm_campaign' => $this->request->post('default_utm_campaign'),
            'default_utm_term' => $this->request->post('default_utm_term'),
            'default_utm_content' => $this->request->post('default_utm_content')
        );

        // Validate
        $validation = ValidationHelper::validate($data, array(
            'name' => 'required|min:3|max:255'
        ));

        if (!$validation['valid']) {
            $this->session->flash('error', implode(', ', array_map('current', $validation['errors'])));
            $this->redirect('/campaigns/' . $id . '/edit');
            return;
        }

        $campaignModel->updateCampaign($id, $data);

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $this->getCurrentTenantId(),
            $this->getCurrentUserId(),
            'campaign',
            $id,
            'updated',
            "Updated campaign: {$data['name']}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Campaign updated successfully');
        $this->redirect('/campaigns');
    }

    public function delete($id) {
        $this->requireRole(array('platform_admin', 'tenant_admin'));
        $this->checkCSRF();

        $campaignModel = new CampaignModel();
        $campaign = $campaignModel->findByTenantAndId($this->getCurrentTenantId(), $id);

        if (!$campaign) {
            $this->response->notFound();
            return;
        }

        $campaignModel->delete($id);

        // Log activity
        $activityLog = new ActivityLogModel();
        $activityLog->log(
            $this->getCurrentTenantId(),
            $this->getCurrentUserId(),
            'campaign',
            $id,
            'deleted',
            "Deleted campaign: {$campaign['name']}",
            $this->request->ip(),
            $this->request->userAgent()
        );

        $this->session->flash('success', 'Campaign deleted successfully');
        $this->redirect('/campaigns');
    }
}
