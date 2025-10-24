<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/controllers/RegisterController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$route = $_GET['route'] ?? 'login';

switch ($route) {
    case 'register':
        (new RegisterController())->show();
        break;
    case 'register_submit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new RegisterController())->submit();
        } else {
            header('Location: ' . base_url('index.php?route=register'));
        }
        break;
    case 'login':
        (new AuthController())->showLogin();
        break;
    case 'login_submit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->login();
        } else {
            header('Location: ' . base_url('index.php?route=login'));
        }
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'dashboard':
        (new AuthController())->dashboard();
        break;
    default:
        http_response_code(404);
        echo "Route not found.";
}
