<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../models/User.php';

class RegisterController extends Controller {
    public function show() {
        $this->view('auth/register', ['title' => 'Register']);
    }

    public function submit() {
        verify_csrf();

        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile_phone'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if ($first === '') $errors['first_name'] = 'First name is required';
        if ($last === '') $errors['last_name'] = 'Last name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email';
        if ($password === '' || strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters';

        $userModel = new User();
        if (empty($errors) && $userModel->findByEmail($email)) {
            $errors['email'] = 'Email already registered';
        }

        if (!empty($errors)) {
            $_SESSION['old'] = $_POST;
            $_SESSION['errors'] = $errors;
            $this->redirect(base_url('index.php?route=register'));
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $userModel->create([
            ':first_name' => $first,
            ':last_name' => $last,
            ':email' => $email,
            ':mobile_phone' => $mobile ?: null,
            ':password' => $hash,
        ]);

        flash('success', 'Registration successful! Please log in.');
        $this->redirect(base_url('index.php?route=login'));
    }
}
