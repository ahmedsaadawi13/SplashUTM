<?php
// FILE: /app/core/Request.php

class Request {
    public function method() {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function isPost() {
        return $this->method() === 'POST';
    }

    public function isGet() {
        return $this->method() === 'GET';
    }

    public function get($key, $default = null) {
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    public function post($key, $default = null) {
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }

    public function input($key, $default = null) {
        if (isset($_POST[$key])) {
            return $_POST[$key];
        }

        if (isset($_GET[$key])) {
            return $_GET[$key];
        }

        return $default;
    }

    public function all() {
        return array_merge($_GET, $_POST);
    }

    public function has($key) {
        return isset($_GET[$key]) || isset($_POST[$key]);
    }

    public function file($key) {
        return isset($_FILES[$key]) ? $_FILES[$key] : null;
    }

    public function header($key, $default = null) {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return isset($_SERVER[$key]) ? $_SERVER[$key] : $default;
    }

    public function ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    public function userAgent() {
        return isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    }

    public function referer() {
        return isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    }

    public function url() {
        return $_SERVER['REQUEST_URI'];
    }

    public function fullUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }

    public function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public function json() {
        $input = file_get_contents('php://input');
        return json_decode($input, true);
    }
}
