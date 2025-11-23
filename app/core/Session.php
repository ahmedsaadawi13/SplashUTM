<?php
// FILE: /app/core/Session.php

class Session {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public function get($key, $default = null) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    public function has($key) {
        return isset($_SESSION[$key]);
    }

    public function remove($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public function flash($key, $value = null) {
        if ($value === null) {
            $flashValue = $this->get('_flash_' . $key);
            $this->remove('_flash_' . $key);
            return $flashValue;
        } else {
            $this->set('_flash_' . $key, $value);
        }
    }

    public function regenerate() {
        session_regenerate_id(true);
    }

    public function destroy() {
        session_destroy();
        $_SESSION = array();
    }

    public function all() {
        return $_SESSION;
    }
}
