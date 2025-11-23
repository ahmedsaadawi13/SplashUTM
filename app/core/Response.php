<?php
// FILE: /app/core/Response.php

class Response {
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

    public function notFound($message = '404 - Not Found') {
        http_response_code(404);
        echo $message;
        exit;
    }

    public function forbidden($message = '403 - Forbidden') {
        http_response_code(403);
        echo $message;
        exit;
    }

    public function unauthorized($message = '401 - Unauthorized') {
        http_response_code(401);
        echo $message;
        exit;
    }

    public function serverError($message = '500 - Internal Server Error') {
        http_response_code(500);
        echo $message;
        exit;
    }

    public function setHeader($name, $value) {
        header("{$name}: {$value}");
    }

    public function setCookie($name, $value, $expire = 0, $path = '/', $domain = '', $secure = false, $httponly = true) {
        setcookie($name, $value, $expire, $path, $domain, $secure, $httponly);
    }
}
