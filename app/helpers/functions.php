<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function base_url($path = '') {
    $config = require __DIR__ . '/../../config/config.php';
    $root = rtrim($config['app_url'], '/');
    if (!$root) {
        // Guess base URL if not set
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $root = $protocol . '://' . $host . $scriptDir;
    }
    return rtrim($root, '/') . '/' . ltrim($path, '/');
}

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(400);
            die('Invalid CSRF token');
        }
    }
}

function flash($key, $message = null) {
    if ($message === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    } else {
        $_SESSION['flash'][$key] = $message;
    }
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: ' . base_url('index.php?route=login'));
        exit;
    }
}
