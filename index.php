<?php
require_once 'config/config.php';

define('APPROOT', dirname(__FILE__) . '/app');

spl_autoload_register(function ($className) {
    $paths = ['models/', 'core/'];
    foreach ($paths as $path) {
        if (file_exists('app/' . $path . $className . '.php')) {
            require_once 'app/' . $path . $className . '.php';
        }
    }
});

$sessionHandler = new SessionHandler();
session_set_save_handler($sessionHandler, true);
session_start();

class App
{
    protected $controller = 'AuthController';
    protected $method = 'index'; 
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        if (!empty($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists('app/controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once 'app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}

$app = new App();