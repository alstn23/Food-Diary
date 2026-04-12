<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/MainController.php';
require_once __DIR__ . '/controllers/RecordController.php';
require_once __DIR__ . '/controllers/FriendController.php';
require_once __DIR__ . '/controllers/AlbumController.php';
require_once __DIR__ . '/controllers/FeedController.php';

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
} elseif ($uri === '/friends') {
    $controller = new FriendController();
    $controller->index();
} elseif ($uri === '/create-room') {
    $controller = new FriendController();
    $controller->createRoom();
} elseif ($uri === '/join') {
    $controller = new FriendController();
    $controller->joinRoom();
} elseif ($uri === '/room') {
    $controller = new FriendController();
    $controller->viewRoom();
} elseif ($uri === '/share') {
    $controller = new RecordController();
    $controller->share();
} elseif ($uri === '/settings') {
    $controller = new UserController();
    $controller->settings();
} elseif ($uri === '/album') {
    $controller = new AlbumController();
    $controller->index();
} elseif ($uri === '/feed') {
    $controller = new FeedController();
    $controller->index();
} else {
    http_response_code(404);
    echo "404 Not Found";
}