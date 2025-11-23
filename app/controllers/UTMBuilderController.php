<?php
// FILE: /app/controllers/UTMBuilderController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/CampaignModel.php';
require_once dirname(__DIR__) . '/helpers/UTMHelper.php';

class UTMBuilderController extends Controller {
    public function index() {
        $this->requireAuth();

        $campaignModel = new CampaignModel();
        $campaigns = $campaignModel->findByTenant($this->getCurrentTenantId());

        $generatedUrl = null;
        $utmParams = array();

        if ($this->request->isPost()) {
            $baseUrl = $this->request->post('base_url');

            $utmParams = array(
                'utm_source' => $this->request->post('utm_source'),
                'utm_medium' => $this->request->post('utm_medium'),
                'utm_campaign' => $this->request->post('utm_campaign'),
                'utm_term' => $this->request->post('utm_term'),
                'utm_content' => $this->request->post('utm_content')
            );

            $generatedUrl = UTMHelper::buildUrl($baseUrl, $utmParams);
        }

        $this->render('utm/builder', array(
            'user' => $this->auth->user(),
            'campaigns' => $campaigns,
            'generatedUrl' => $generatedUrl,
            'utmParams' => $utmParams,
            'success' => $this->session->flash('success')
        ));
    }

    public function loadCampaignDefaults($campaignId) {
        $this->requireAuth();

        $campaignModel = new CampaignModel();
        $campaign = $campaignModel->findByTenantAndId($this->getCurrentTenantId(), $campaignId);

        if (!$campaign) {
            $this->json(array('error' => 'Campaign not found'), 404);
            return;
        }

        $this->json(array(
            'utm_source' => $campaign['default_utm_source'],
            'utm_medium' => $campaign['default_utm_medium'],
            'utm_campaign' => $campaign['default_utm_campaign'],
            'utm_term' => $campaign['default_utm_term'],
            'utm_content' => $campaign['default_utm_content']
        ));
    }
}
