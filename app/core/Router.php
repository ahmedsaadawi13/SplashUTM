<?php
// FILE: /app/core/Router.php

class Router {
    private $routes = array();
    private $namedRoutes = array();

    public function get($pattern, $callback, $name = null) {
        $this->addRoute('GET', $pattern, $callback, $name);
    }

    public function post($pattern, $callback, $name = null) {
        $this->addRoute('POST', $pattern, $callback, $name);
    }

    public function put($pattern, $callback, $name = null) {
        $this->addRoute('PUT', $pattern, $callback, $name);
    }

    public function delete($pattern, $callback, $name = null) {
        $this->addRoute('DELETE', $pattern, $callback, $name);
    }

    public function any($pattern, $callback, $name = null) {
        $this->addRoute('ANY', $pattern, $callback, $name);
    }

    private function addRoute($method, $pattern, $callback, $name = null) {
        $route = array(
            'method' => $method,
            'pattern' => $pattern,
            'callback' => $callback
        );

        $this->routes[] = $route;

        if ($name) {
            $this->namedRoutes[$name] = $pattern;
        }
    }

    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        // Remove query string
        $pos = strpos($requestUri, '?');
        if ($pos !== false) {
            $requestUri = substr($requestUri, 0, $pos);
        }

        // Remove base path if needed
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if (strlen($basePath) > 0 && strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        $requestUri = '/' . trim($requestUri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== 'ANY' && $route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = $this->convertPattern($route['pattern']);

            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);

                return $this->callCallback($route['callback'], $matches);
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo '404 - Not Found';
        return;
    }

    private function convertPattern($pattern) {
        // Convert :param to regex
        $pattern = preg_replace('/\/{([^\/]+)}/', '/(?P<$1>[^/]+)', $pattern);
        return '#^' . $pattern . '$#';
    }

    private function callCallback($callback, $params = array()) {
        if (is_callable($callback)) {
            return call_user_func_array($callback, $params);
        }

        if (is_string($callback)) {
            $parts = explode('@', $callback);
            if (count($parts) === 2) {
                $controllerName = $parts[0];
                $methodName = $parts[1];

                $controllerFile = dirname(__DIR__) . '/controllers/' . $controllerName . '.php';

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;

                    if (class_exists($controllerName)) {
                        $controller = new $controllerName();

                        if (method_exists($controller, $methodName)) {
                            return call_user_func_array(array($controller, $methodName), $params);
                        }
                    }
                }
            }
        }

        throw new Exception('Invalid route callback');
    }

    public function url($name, $params = array()) {
        if (!isset($this->namedRoutes[$name])) {
            return '#';
        }

        $pattern = $this->namedRoutes[$name];

        foreach ($params as $key => $value) {
            $pattern = str_replace('{' . $key . '}', $value, $pattern);
        }

        return $pattern;
    }
}
