<?php

require_once 'core/identifier.php';

session_name('ENHANCEMENTSESSID');
session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_path' => BASE_URL,
]);

require_once 'core/controller.php';
require_once 'core/database.php';

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

    $routeController = $url[0] ?? '';
    $routeAction = $url[1] ?? 'index';

    $isLoginRoute = $routeController === 'authcontroller'
    && in_array($routeAction, ['index', 'login'], true);

if (!$isLoginRoute && empty($_SESSION['staff']['id'])) {
    header('Location: ' . BASE_URL . 'authcontroller', true, 303);
    exit;
}

if (!empty($url[0])) {
    $controllerName = $url[0];
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }  
  $params = array_slice($url, 2);
  $controllerFile = "controllers/$controllerName.php";
}
else {
     require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}

?>
