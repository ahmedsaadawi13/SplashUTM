<?php
// FILE: /app/core/Auth.php

class Auth {
    private $session;

    public function __construct() {
        $this->session = new Session();
    }

    public function check() {
        return $this->session->has('user_id');
    }

    public function user() {
        if (!$this->check()) {
            return null;
        }

        $userId = $this->session->get('user_id');

        require_once dirname(__DIR__) . '/models/UserModel.php';
        $userModel = new UserModel();

        return $userModel->findById($userId);
    }

    public function id() {
        return $this->session->get('user_id');
    }

    public function login($user) {
        $this->session->regenerate();
        $this->session->set('user_id', $user['id']);
        $this->session->set('user_role', $user['role']);
        $this->session->set('tenant_id', $user['tenant_id']);

        // Update last login
        require_once dirname(__DIR__) . '/models/UserModel.php';
        $userModel = new UserModel();
        $userModel->updateLastLogin($user['id']);

        return true;
    }

    public function logout() {
        $this->session->remove('user_id');
        $this->session->remove('user_role');
        $this->session->remove('tenant_id');
        $this->session->destroy();

        return true;
    }

    public function hasRole($role) {
        if (!$this->check()) {
            return false;
        }

        $user = $this->user();

        if (is_array($role)) {
            return in_array($user['role'], $role);
        }

        return $user['role'] === $role;
    }

    public function isPlatformAdmin() {
        return $this->hasRole('platform_admin');
    }

    public function isTenantAdmin() {
        return $this->hasRole('tenant_admin');
    }

    public function canAccessTenant($tenantId) {
        if (!$this->check()) {
            return false;
        }

        $user = $this->user();

        if ($user['role'] === 'platform_admin') {
            return true;
        }

        return $user['tenant_id'] == $tenantId;
    }

    public function attempt($email, $password) {
        require_once dirname(__DIR__) . '/models/UserModel.php';
        $userModel = new UserModel();

        $user = $userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if ($user['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        $this->login($user);

        return true;
    }
}
