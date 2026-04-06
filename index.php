<?php
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/MainController.php';
require_once __DIR__ . '/controllers/RecordController.php';
require_once __DIR__ . '/controllers/ApiController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (preg_match('/\.(?:png|jpg|jpeg|gif)$/', $uri)) {
    return false;
}

if ($uri === '/') {
    $controller = new MainController();
    $controller->index();
} elseif ($uri === '/login') {
    require_once __DIR__ . '/views/login.php';
} elseif ($uri === '/auth/kakao') {
    $controller = new AuthController();
    $controller->kakaoCallback();
} elseif ($uri === '/logout') {
    $controller = new MainController();
    $controller->logout();
} elseif ($uri === '/record') {
    $controller = new RecordController();
    $controller->index();
} elseif ($uri === '/delete-meal') {
    $controller = new RecordController();
    $controller->delete();
} elseif ($uri === '/api/search') {
    $controller = new ApiController();
    $controller->searchFood();
} else {
    http_response_code(404);
    echo "404 Not Found";
}