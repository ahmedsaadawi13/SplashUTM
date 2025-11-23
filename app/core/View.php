<?php
// FILE: /app/core/View.php

class View {
    protected $viewsPath;
    protected $layoutPath;

    public function __construct() {
        $this->viewsPath = dirname(__DIR__) . '/views/';
        $this->layoutPath = $this->viewsPath . 'layouts/';
    }

    public function render($template, $data = array(), $layout = 'main') {
        extract($data);

        ob_start();
        $viewFile = $this->viewsPath . $template . '.php';

        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View not found: {$template}");
        }

        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = $this->layoutPath . $layout . '.php';
            if (file_exists($layoutFile)) {
                ob_start();
                include $layoutFile;
                $output = ob_get_clean();
                echo $output;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    public function partial($partial, $data = array()) {
        extract($data);
        $partialFile = $this->viewsPath . 'partials/' . $partial . '.php';

        if (file_exists($partialFile)) {
            include $partialFile;
        } else {
            throw new Exception("Partial not found: {$partial}");
        }
    }

    public function e($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}
