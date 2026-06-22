<?php
require_once __DIR__ . '/../../core/Controller.php';

class AuthController extends Controller {
    
    public function loginForm() {
        if ($this->auth->isLoggedIn()) {
            if ($this->auth->isAdmin()) {
                $this->redirect('admin/dashboard');
            } elseif ($this->auth->isLecturer()) {
                $this->redirect('lecturer/dashboard');
            } else {
                $this->redirect('student/dashboard');
            }
            return;
        }
        $this->view('auth/login');
    }
    
    public function login() {
        if (!$this->isPost()) {
            $this->redirect('login');
            return;
        }
        
        $email = $this->getPost('email');
        $password = $this->getPost('password');
        
        // Use DB-backed authentication (core/Auth.php)
        $isLoggedIn = $this->auth->login($email, $password);

        if ($isLoggedIn) {
            if ($this->auth->isAdmin()) {
                $this->redirect('admin/dashboard');
            } elseif ($this->auth->isLecturer()) {
                $this->redirect('lecturer/dashboard');
            } else {
                $this->redirect('student/dashboard');
            }
            return;
        }

        $this->view('auth/login', ['error' => 'Invalid email or password!']);
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('login');
    }
}
?>