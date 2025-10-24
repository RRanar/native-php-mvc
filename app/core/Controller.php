<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "View not found: " . htmlspecialchars($view);
            return;
        }
        include __DIR__ . '/../views/layout.php';
    }

    protected function redirect($path) {
        header("Location: {$path}");
        exit;
    }
}
