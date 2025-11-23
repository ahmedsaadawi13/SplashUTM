<?php
// FILE: /app/controllers/AuthController.php

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/models/ActivityLogModel.php';

class AuthController extends Controller {
    public function showLogin() {
        if ($this->auth->check()) {
            $this->redirect('/dashboard');
            return;
        }

        $this->render('auth/login', array(
            'error' => $this->session->flash('error'),
            'success' => $this->session->flash('success')
        ), 'auth');
    }

    public function login() {
        if (!$this->request->isPost()) {
            $this->redirect('/login');
            return;
        }

        $this->checkCSRF();

        $email = $this->request->post('email');
        $password = $this->request->post('password');

        if (empty($email) || empty($password)) {
            $this->session->flash('error', 'Email and password are required');
            $this->redirect('/login');
            return;
        }

        // Simple rate limiting
        $attempts = $this->session->get('login_attempts', 0);
        $lastAttempt = $this->session->get('last_login_attempt', 0);

        if ($attempts >= 5 && (time() - $lastAttempt) < 300) {
            $this->session->flash('error', 'Too many login attempts. Please try again in 5 minutes.');
            $this->redirect('/login');
            return;
        }

        if ($this->auth->attempt($email, $password)) {
            $this->session->remove('login_attempts');
            $this->session->remove('last_login_attempt');

            // Log activity
            $user = $this->auth->user();
            $activityLog = new ActivityLogModel();
            $activityLog->log(
                $user['tenant_id'],
                $user['id'],
                'user',
                $user['id'],
                'login',
                'User logged in',
                $this->request->ip(),
                $this->request->userAgent()
            );

            $this->redirect('/dashboard');
        } else {
            $this->session->set('login_attempts', $attempts + 1);
            $this->session->set('last_login_attempt', time());

            $this->session->flash('error', 'Invalid email or password');
            $this->redirect('/login');
        }
    }

    public function logout() {
        if ($this->auth->check()) {
            $user = $this->auth->user();

            // Log activity
            $activityLog = new ActivityLogModel();
            $activityLog->log(
                $user['tenant_id'],
                $user['id'],
                'user',
                $user['id'],
                'logout',
                'User logged out',
                $this->request->ip(),
                $this->request->userAgent()
            );

            $this->auth->logout();
        }

        $this->session->flash('success', 'You have been logged out');
        $this->redirect('/login');
    }

    public function showForgotPassword() {
        $this->render('auth/forgot-password', array(
            'error' => $this->session->flash('error'),
            'success' => $this->session->flash('success')
        ), 'auth');
    }

    public function forgotPassword() {
        if (!$this->request->isPost()) {
            $this->redirect('/forgot-password');
            return;
        }

        $this->checkCSRF();

        $email = $this->request->post('email');

        if (empty($email)) {
            $this->session->flash('error', 'Email is required');
            $this->redirect('/forgot-password');
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        // Always show success message for security (don't reveal if email exists)
        $this->session->flash('success', 'If an account exists with this email, a password reset link has been sent.');

        if ($user) {
            // In a real application, send an email with a reset token
            // For now, just log it
            error_log("Password reset requested for: {$email}");
        }

        $this->redirect('/forgot-password');
    }
}
