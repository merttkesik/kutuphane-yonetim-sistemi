<?php
chdir(dirname(__DIR__));
set_include_path(get_include_path() . PATH_SEPARATOR . dirname(__DIR__) . '/app');

require_once 'app/config/database.php';
require_once 'app/helpers/init.php';

SessionHelper::init($pdo);

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParams = explode('/', filter_var($url, FILTER_SANITIZE_URL));

$route = isset($urlParams[0]) && $urlParams[0] != '' ? $urlParams[0] : '';
$action = isset($urlParams[1]) && $urlParams[1] != '' ? $urlParams[1] : 'index';

$idParam = '';
if (count($urlParams) > 2) {
    $idParam = implode('/', array_slice($urlParams, 2));
}
$_GET['id'] = $idParam !== '' ? $idParam : null;

$_GET['route'] = $route;
$_GET['action'] = $action;

if (empty($route)) {
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'member') {
        $route = 'member_dashboard';
    } else {
        $route = 'dashboard';
    }
} else if ($route === 'dashboard') {
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'member') {
        header("Location: " . BASE_URL . "member_dashboard");
        exit;
    }
}

$formattedRoute = str_replace('_', ' ', $route);
$formattedRoute = str_replace(' ', '', ucwords($formattedRoute));
$controllerName = $formattedRoute . 'Controller';
$controllerFile = "app/controllers/{$controllerName}.php";

if ($route === '404') {
    $controllerName = 'ErrorController';
    $controllerFile = 'app/controllers/ErrorController.php';
    $action = 'notFound';
}

if (!isset($_SESSION['user_id']) && $controllerName !== 'AuthController') {
    header("Location: " . BASE_URL . "auth/login");
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        if ($controllerName === 'ErrorController') {
            $controller = new $controllerName();
        } else {
            $controller = new $controllerName($pdo);
        }
        
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            require_once 'app/controllers/ErrorController.php';
            $errorController = new ErrorController();
            $errorController->notFound();
        }
    } else {
        require_once 'app/controllers/ErrorController.php';
        $errorController = new ErrorController();
        $errorController->notFound();
    }
} else {
    require_once 'app/controllers/ErrorController.php';
    $errorController = new ErrorController();
    $errorController->notFound();
}
?>