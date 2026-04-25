<?php
// =====================================================
// BASE CONTROLLER - All controllers extend this
// =====================================================

class Controller {
    protected $auth;
    protected $db;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance()->getConnection();
    }
    
    protected function view($view, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../app/views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View not found: " . $view);
        }
    }
    
    protected function redirect($url) {
        header('Location: ' . BASE_URL . ltrim($url, '/'));
        exit();
    }
    
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    protected function getPost($key, $default = null) {
        return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key])) : $default;
    }
    
    protected function getQuery($key, $default = null) {
        return isset($_GET[$key]) ? htmlspecialchars(trim($_GET[$key])) : $default;
    }
}
?>