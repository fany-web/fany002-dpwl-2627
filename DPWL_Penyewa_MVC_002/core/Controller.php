<?php
class Controller {
    protected function view($file, $data = []) {
        extract($data);
        require __DIR__ . '/../view/layout/header.php';
        require __DIR__ . '/../view/' . $file . '.php';
        require __DIR__ . '/../view/layout/footer.php';
    }
    protected function redirect($route) {
        header('Location: ' . BASEURL . '/index.php?url=' . $route);
        exit;
    }
}
