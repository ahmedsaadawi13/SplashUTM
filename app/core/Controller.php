<?php
// FILE: /app/core/Controller.php

class Controller {
    protected $view;
    protected $request;
    protected $response;
    protected $session;
    protected $auth;

    public function __construct() {
        $this->view = new View();
        $this->request = new Request();
        $this->response = new Response();
        $this->session = new Session();
        $this->auth = new Auth();
    }

    protected function render($template, $data = array()) {
        return $this->view->render($template, $data);
    }

    protected function json($data, $statusCode = 200) {
        return $this->response->json($data, $statusCode);
    }

    protected function redirect($url) {
        return $this->response->redirect($url);
    }

    protected function requireAuth() {
        if (!$this->auth->check()) {
            $this->redirect('/login');
            exit;
        }
    }

    protected function requireRole($roles) {
        if (!$this->auth->check()) {
            $this->redirect('/login');
            exit;
        }

        if (!is_array($roles)) {
            $roles = array($roles);
        }

        $userRole = $this->auth->user()['role'];

        if (!in_array($userRole, $roles)) {
            $this->response->forbidden();
            exit;
        }
    }

    protected function requireTenantAccess($tenantId) {
        if (!$this->auth->check()) {
            $this->redirect('/login');
            exit;
        }

        $user = $this->auth->user();

        if ($user['role'] !== 'platform_admin' && $user['tenant_id'] != $tenantId) {
            $this->response->forbidden();
            exit;
        }
    }

    protected function getCurrentTenantId() {
        if (!$this->auth->check()) {
            return null;
        }

        $user = $this->auth->user();
        return $user['tenant_id'];
    }

    protected function getCurrentUserId() {
        if (!$this->auth->check()) {
            return null;
        }

        $user = $this->auth->user();
        return $user['id'];
    }

    protected function checkCSRF() {
        if (!CSRF::verify($this->request->post('csrf_token'))) {
            $this->response->forbidden('Invalid CSRF token');
            exit;
        }
    }
}
