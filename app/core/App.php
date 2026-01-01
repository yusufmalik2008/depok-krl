<?php
require_once 'Controller.php';

class App {
    protected $controller = 'Home';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Get controller name from URL, default to 'home' → 'Home'
        $controllerName = 'Home';
        if (!empty($url[0])) {
            $controllerName = ucfirst($url[0]);
        }

        // Check if the controller file exists
        $controllerPath = '../app/controllers/' . $controllerName . '.php';
        if (file_exists($controllerPath)) {
            $this->controller = $controllerName;
            unset($url[0]);
        }

        // Load the controller
        require_once $controllerPath;

        // Instantiate controller
        $this->controller = new $this->controller;

        // Get method from URL
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Get parameters
        $this->params = $url ? array_values($url) : [];

        // Call controller method with params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
?>