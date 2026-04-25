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
        
        // HARDCODED LOGIN - WORKING VERSION
        // Admin login
        if ($email == 'admin@uas.com' && $password == 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Administrator';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'admin';
            $this->redirect('admin/dashboard');
            return;
        }
        
        // Lecturer login
        if ($email == 'khaalid@uas.com' && $password == 'lecturer123') {
            $_SESSION['user_id'] = 2;
            $_SESSION['user_name'] = 'Khaalid Ahmed';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'lecturer';
            $this->redirect('lecturer/dashboard');
            return;
        }
        
        // Student login
        if ($email == 'khalid@student.com' && $password == '2024/CS/001') {
            $_SESSION['user_id'] = 5;
            $_SESSION['user_name'] = 'Khalid Hersi';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'student';
            $this->redirect('student/dashboard');
            return;
        }
        
        // Additional students
        $students = [
            'suhayb@student.com' => '2024/CS/002',
            'haamud@student.com' => '2024/CS/003',
            'fadxi@student.com' => '2024/CS/004',
            'nasrin@student.com' => '2024/CS/005',
            'farxiya@student.com' => '2024/CS/006'
        ];
        
        foreach ($students as $studentEmail => $studentRegNo) {
            if ($email == $studentEmail && $password == $studentRegNo) {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = ucfirst(explode('@', $email)[0]);
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'student';
                $this->redirect('student/dashboard');
                return;
            }
        }
        
        // If none match
        $this->view('auth/login', ['error' => 'Invalid email or password!']);
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('login');
    }
}
?>