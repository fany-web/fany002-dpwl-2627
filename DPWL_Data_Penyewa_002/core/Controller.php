<?php
class Controller {
    protected function view($file, $data = []) {
        extract($data);
        require __DIR__ . '/../view/layout/header.php';
        require __DIR__ . '/../view/' . $file . '.php';
        require __DIR__ . '/../view/layout/footer.php';
    }
    protected function redirect($path = 'Penyewa_C002/index') {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
    protected function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
