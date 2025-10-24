<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    public function showLogin() {
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login() {
        verify_csrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email';
        if ($password === '') $errors['password'] = 'Password is required';

        if (!empty($errors)) {
            $_SESSION['old'] = $_POST;
            $_SESSION['errors'] = $errors;
            $this->redirect(base_url('index.php?route=login'));
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Email or password is incorrect');
            $_SESSION['old'] = $_POST;
            $this->redirect(base_url('index.php?route=login'));
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email']
        ];

        $this->redirect(base_url('index.php?route=dashboard'));
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        $this->redirect(base_url('index.php?route=login'));
    }

    public function dashboard() {
        require_login();
        $this->view('auth/dashboard', ['title' => 'Dashboard']);
    }
}
