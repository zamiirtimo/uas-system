<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Lecturer.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/Notification.php';

class AdminController extends Controller {
    
    private function upsertSetting(string $key, $value): bool {
        $stmt = $this->db->prepare("
            INSERT INTO settings (setting_key, setting_value)
            VALUES (:key, :value)
            ON DUPLICATE KEY UPDATE setting_value = :value
        ");
        return $stmt->execute([':key' => $key, ':value' => $value]);
    }
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireRole('admin');
    }
    
    // =====================================================
    // DASHBOARD WITH CHARTS DATA
    // =====================================================
    
    public function dashboard() {
        $studentModel = new Student();
        $lecturerModel = new Lecturer();
        $courseModel = new Course();
        $attendanceModel = new Attendance();
        $departmentModel = new Department();
        
        $data = [
            'total_students' => $studentModel->count(),
            'total_lecturers' => $lecturerModel->count(),
            'total_courses' => $courseModel->count(),
            'total_departments' => $departmentModel->count(),
            'attendance_summary' => $attendanceModel->getAttendanceSummary(),
            'recent_attendance' => $attendanceModel->getAttendanceByDate(date('Y-m-d')),
            'weekly_attendance' => $attendanceModel->getWeeklyAttendance(),
            'departments' => $departmentModel->getAllWithCounts()
        ];
        
        $this->view('admin/dashboard', $data);
    }
    
    // =====================================================
    // STUDENT MANAGEMENT (WITH SEARCH & PAGINATION & DEPARTMENT)
    // =====================================================
    
    public function students() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $departmentId = isset($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        
        $searchCondition = "";
        $params = [];
        
        if (!empty($search)) {
            $searchCondition .= " AND (u.name LIKE :search OR u.email LIKE :search OR s.reg_no LIKE :search OR s.phone LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if ($departmentId) {
            $searchCondition .= " AND s.department_id = :department_id";
            $params[':department_id'] = $departmentId;
        }
        
        $countSql = "SELECT COUNT(*) as total FROM students s 
                     JOIN users u ON s.user_id = u.id 
                     WHERE 1=1" . $searchCondition;
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value);
        }
        $countStmt->execute();
        $totalRecords = $countStmt->fetch()['total'];
        $totalPages = ceil($totalRecords / $perPage);
        
        $sql = "
            SELECT s.*, u.name, u.email, u.created_at as joined_at, 
                   c.code as course_code, d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            WHERE 1=1 $searchCondition
            ORDER BY s.id DESC
            LIMIT :offset, :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->execute();
        $students = $stmt->fetchAll();
        
        $paginationHtml = $this->generatePagination($page, $totalPages, $search);
        
        $departmentModel = new Department();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/students', [
            'students' => $students,
            'search' => $search,
            'department_id' => $departmentId,
            'departments' => $departments,
            'pagination' => $paginationHtml,
            'totalRecords' => $totalRecords
        ]);
    }
    
    private function generatePagination($currentPage, $totalPages, $search = '') {
        if ($totalPages <= 1) return '';
        
        $queryParam = !empty($search) ? "&search=" . urlencode($search) : "";
        $html = '<div class="pagination-container"><div class="pagination">';
        
        if ($currentPage > 1) {
            $html .= '<a href="?page=' . ($currentPage - 1) . $queryParam . '" class="btn-custom btn-outline-custom">« Previous</a>';
        }
        
        $start = max(1, $currentPage - 2);
        $end = min($totalPages, $currentPage + 2);
        
        if ($start > 1) {
            $html .= '<a href="?page=1' . $queryParam . '" class="btn-custom btn-outline-custom">1</a>';
            if ($start > 2) $html .= '<span class="btn-custom btn-outline-custom disabled">...</span>';
        }
        
        for ($i = $start; $i <= $end; $i++) {
            if ($i == $currentPage) {
                $html .= '<span class="btn-custom btn-primary-custom">' . $i . '</span>';
            } else {
                $html .= '<a href="?page=' . $i . $queryParam . '" class="btn-custom btn-outline-custom">' . $i . '</a>';
            }
        }
        
        if ($end < $totalPages) {
            if ($end < $totalPages - 1) $html .= '<span class="btn-custom btn-outline-custom disabled">...</span>';
            $html .= '<a href="?page=' . $totalPages . $queryParam . '" class="btn-custom btn-outline-custom">' . $totalPages . '</a>';
        }
        
        if ($currentPage < $totalPages) {
            $html .= '<a href="?page=' . ($currentPage + 1) . $queryParam . '" class="btn-custom btn-outline-custom">Next »</a>';
        }
        
        $html .= '</div></div>';
        return $html;
    }
    
    public function addStudentForm() {
        $courseModel = new Course();
        $departmentModel = new Department();
        
        $courses = $courseModel->findAll();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/add_student', [
            'courses' => $courses,
            'departments' => $departments
        ]);
    }
    
    public function addStudent() {
        if (!$this->isPost()) {
            $this->redirect('admin/add_student');
            return;
        }
        
        $studentModel = new Student();
        $data = [
            'name' => $this->getPost('name'),
            'email' => $this->getPost('email'),
            'reg_no' => $this->getPost('reg_no'),
            'phone' => $this->getPost('phone'),
            'course_id' => $this->getPost('course_id'),
            'department_id' => $this->getPost('department_id')
        ];
        
        if ($studentModel->createWithUser($data)) {
            $_SESSION['success'] = "Student added successfully! Username/Password: " . $data['reg_no'];
            $this->redirect('admin/students');
        } else {
            $courseModel = new Course();
            $departmentModel = new Department();
            $this->view('admin/add_student', [
                'courses' => $courseModel->findAll(),
                'departments' => $departmentModel->findAll(),
                'error' => 'Failed to add student'
            ]);
        }
    }
    
    public function deleteStudent($id) {
        $studentModel = new Student();
        $studentModel->deleteWithUser($id);
        $_SESSION['success'] = "Student deleted successfully!";
        $this->redirect('admin/students');
    }
    
    // =====================================================
    // STUDENT VIEW & EDIT
    // =====================================================
    
    public function viewStudent($id) {
        $studentModel = new Student();
        $student = $studentModel->getStudentWithDetails($id);
        
        if (!$student) {
            $_SESSION['error'] = "Student not found!";
            $this->redirect('admin/students');
            return;
        }
        
        $this->view('admin/view_student', ['student' => $student]);
    }
    
    public function editStudentForm($id) {
        $studentModel = new Student();
        $courseModel = new Course();
        $departmentModel = new Department();
        
        $student = $studentModel->getStudentWithDetails($id);
        
        if (!$student) {
            $_SESSION['error'] = "Student not found!";
            $this->redirect('admin/students');
            return;
        }
        
        $courses = $courseModel->findAll();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/edit_student', [
            'student' => $student,
            'courses' => $courses,
            'departments' => $departments
        ]);
    }
    
    public function updateStudent($id) {
        if (!$this->isPost()) {
            $this->redirect('admin/students');
            return;
        }
        
        $studentModel = new Student();
        $data = [
            'name' => $this->getPost('name'),
            'email' => $this->getPost('email'),
            'reg_no' => $this->getPost('reg_no'),
            'phone' => $this->getPost('phone'),
            'course_id' => $this->getPost('course_id'),
            'department_id' => $this->getPost('department_id')
        ];
        
        $stmt = $this->db->prepare("SELECT id FROM students WHERE reg_no = :reg_no AND id != :id");
        $stmt->execute([':reg_no' => $data['reg_no'], ':id' => $id]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Registration number already exists!";
            $this->redirect('admin/students');
            return;
        }
        
        if ($studentModel->updateStudent($id, $data)) {
            $_SESSION['success'] = "Student updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update student!";
        }
        
        $this->redirect('admin/students');
    }
    
    // =====================================================
    // COURSE MANAGEMENT (WITH SEARCH & DEPARTMENT)
    // =====================================================
    
    public function courses() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $departmentId = isset($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        
        $sql = "
            SELECT c.*, l.staff_id, u.name as lecturer_name, d.name as department_name
            FROM courses c
            LEFT JOIN lecturers l ON c.lecturer_id = l.id
            LEFT JOIN users u ON l.user_id = u.id
            LEFT JOIN departments d ON c.department_id = d.id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (c.code LIKE :search OR c.name LIKE :search OR u.name LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if ($departmentId) {
            $sql .= " AND c.department_id = :department_id";
            $params[':department_id'] = $departmentId;
        }
        
        $sql .= " ORDER BY c.id DESC";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $courses = $stmt->fetchAll();
        
        $departmentModel = new Department();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/courses', [
            'courses' => $courses,
            'search' => $search,
            'department_id' => $departmentId,
            'departments' => $departments
        ]);
    }
    
    public function addCourseForm() {
        $lecturerModel = new Lecturer();
        $departmentModel = new Department();
        
        $lecturers = $lecturerModel->getAllWithUser();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/add_course', [
            'lecturers' => $lecturers,
            'departments' => $departments
        ]);
    }
    
    public function addCourse() {
        if (!$this->isPost()) {
            $this->redirect('admin/add_course');
            return;
        }
        
        $courseModel = new Course();
        $data = [
            'code' => $this->getPost('code'),
            'name' => $this->getPost('name'),
            'lecturer_id' => $this->getPost('lecturer_id'),
            'credit_hours' => $this->getPost('credit_hours'),
            'department_id' => $this->getPost('department_id')
        ];
        
        if ($courseModel->createCourse($data)) {
            $_SESSION['success'] = "Course added successfully!";
            $this->redirect('admin/courses');
        } else {
            $this->redirect('admin/add_course');
        }
    }
    
    public function deleteCourse($id) {
        $courseModel = new Course();
        $courseModel->deleteCourse($id);
        $_SESSION['success'] = "Course deleted successfully!";
        $this->redirect('admin/courses');
    }
    
    // =====================================================
    // COURSE VIEW & EDIT
    // =====================================================
    
    public function viewCourse($id) {
        $courseModel = new Course();
        $course = $courseModel->getCourseWithDetails($id);
        
        if (!$course) {
            $_SESSION['error'] = "Course not found!";
            $this->redirect('admin/courses');
            return;
        }
        
        $this->view('admin/view_course', ['course' => $course]);
    }
    
    public function editCourseForm($id) {
        $courseModel = new Course();
        $lecturerModel = new Lecturer();
        $departmentModel = new Department();
        
        $course = $courseModel->findById($id);
        
        if (!$course) {
            $_SESSION['error'] = "Course not found!";
            $this->redirect('admin/courses');
            return;
        }
        
        $lecturers = $lecturerModel->getAllWithUser();
        $departments = $departmentModel->findAll();
        
        $this->view('admin/edit_course', [
            'course' => $course,
            'lecturers' => $lecturers,
            'departments' => $departments
        ]);
    }
    
    public function updateCourse($id) {
        if (!$this->isPost()) {
            $this->redirect('admin/courses');
            return;
        }
        
        $courseModel = new Course();
        $data = [
            'code' => $this->getPost('code'),
            'name' => $this->getPost('name'),
            'credit_hours' => $this->getPost('credit_hours'),
            'lecturer_id' => $this->getPost('lecturer_id'),
            'department_id' => $this->getPost('department_id')
        ];
        
        $stmt = $this->db->prepare("SELECT id FROM courses WHERE code = :code AND id != :id");
        $stmt->execute([':code' => $data['code'], ':id' => $id]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Course code already exists!";
            $this->redirect('admin/courses');
            return;
        }
        
        if ($courseModel->updateCourse($id, $data)) {
            $_SESSION['success'] = "Course updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update course!";
        }
        
        $this->redirect('admin/courses');
    }
    
    // =====================================================
    // LECTURER MANAGEMENT (WITH SEARCH)
    // =====================================================
    
    public function lecturers() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        
        if (!empty($search)) {
            $stmt = $this->db->prepare("
                SELECT l.*, u.name, u.email
                FROM lecturers l
                JOIN users u ON l.user_id = u.id
                WHERE u.name LIKE :search OR u.email LIKE :search OR l.staff_id LIKE :search OR l.department LIKE :search
                ORDER BY l.id DESC
            ");
            $stmt->execute([':search' => "%$search%"]);
            $lecturers = $stmt->fetchAll();
        } else {
            $lecturerModel = new Lecturer();
            $lecturers = $lecturerModel->getAllWithUser();
        }
        
        $this->view('admin/lecturers', ['lecturers' => $lecturers, 'search' => $search]);
    }
    
    public function addLecturerForm() {
        $this->view('admin/add_lecturer');
    }
    
    public function addLecturer() {
        if (!$this->isPost()) {
            $this->redirect('admin/add_lecturer');
            return;
        }
        
        $lecturerModel = new Lecturer();
        $data = [
            'name' => $this->getPost('name'),
            'email' => $this->getPost('email'),
            'staff_id' => $this->getPost('staff_id'),
            'department' => $this->getPost('department'),
            'phone' => $this->getPost('phone')
        ];
        
        if ($lecturerModel->createWithUser($data)) {
            $_SESSION['success'] = "Lecturer added successfully! Password: " . $data['staff_id'];
            $this->redirect('admin/lecturers');
        } else {
            $this->view('admin/add_lecturer', ['error' => 'Failed to add lecturer']);
        }
    }
    
    public function deleteLecturer($id) {
        $lecturerModel = new Lecturer();
        $lecturerModel->deleteWithUser($id);
        $_SESSION['success'] = "Lecturer deleted successfully!";
        $this->redirect('admin/lecturers');
    }
    
    // =====================================================
    // LECTURER VIEW & EDIT
    // =====================================================
    
    public function viewLecturer($id) {
        $lecturerModel = new Lecturer();
        $lecturer = $lecturerModel->getLecturerWithDetails($id);
        
        if (!$lecturer) {
            $_SESSION['error'] = "Lecturer not found!";
            $this->redirect('admin/lecturers');
            return;
        }
        
        $this->view('admin/view_lecturer', ['lecturer' => $lecturer]);
    }
    
    public function editLecturerForm($id) {
        $lecturerModel = new Lecturer();
        $lecturer = $lecturerModel->getLecturerWithDetails($id);
        
        if (!$lecturer) {
            $_SESSION['error'] = "Lecturer not found!";
            $this->redirect('admin/lecturers');
            return;
        }
        
        $this->view('admin/edit_lecturer', ['lecturer' => $lecturer]);
    }
    
    public function updateLecturer($id) {
        if (!$this->isPost()) {
            $this->redirect('admin/lecturers');
            return;
        }
        
        $lecturerModel = new Lecturer();
        $data = [
            'name' => $this->getPost('name'),
            'email' => $this->getPost('email'),
            'staff_id' => $this->getPost('staff_id'),
            'department' => $this->getPost('department'),
            'phone' => $this->getPost('phone')
        ];
        
        // Check if staff_id already exists for another lecturer
        $stmt = $this->db->prepare("SELECT id FROM lecturers WHERE staff_id = :staff_id AND id != :id");
        $stmt->execute([':staff_id' => $data['staff_id'], ':id' => $id]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Staff ID already exists!";
            $this->redirect('admin/lecturers');
            return;
        }
        
        if ($lecturerModel->updateLecturer($id, $data)) {
            $_SESSION['success'] = "Lecturer updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update lecturer!";
        }
        
        $this->redirect('admin/lecturers');
    }
    
    // =====================================================
    // DEPARTMENT MANAGEMENT
    // =====================================================
    
    public function departments() {
        $departmentModel = new Department();
        $departments = $departmentModel->getAllWithCounts();
        
        $this->view('admin/departments', ['departments' => $departments]);
    }
    
    public function addDepartmentForm() {
        $this->view('admin/add_department');
    }
    
    public function addDepartment() {
        if (!$this->isPost()) {
            $this->redirect('admin/departments');
            return;
        }
        
        $name = $this->getPost('name');
        $code = $this->getPost('code');
        $description = $this->getPost('description');
        
        $stmt = $this->db->prepare("SELECT id FROM departments WHERE code = :code");
        $stmt->execute([':code' => $code]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Department code already exists!";
            $this->redirect('admin/departments');
            return;
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO departments (name, code, description) 
            VALUES (:name, :code, :description)
        ");
        
        if ($stmt->execute([':name' => $name, ':code' => $code, ':description' => $description])) {
            $_SESSION['success'] = "Department added successfully!";
        } else {
            $_SESSION['error'] = "Failed to add department!";
        }
        
        $this->redirect('admin/departments');
    }
    
    public function deleteDepartment($id) {
        $studentModel = new Student();
        $courseModel = new Course();
        
        $studentCount = $studentModel->countStudentsByDepartment($id);
        $courseCount = $courseModel->countCoursesByDepartment($id);
        
        if ($studentCount > 0 || $courseCount > 0) {
            $_SESSION['error'] = "Cannot delete department with existing students or courses!";
        } else {
            $stmt = $this->db->prepare("DELETE FROM departments WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $_SESSION['success'] = "Department deleted successfully!";
        }
        
        $this->redirect('admin/departments');
    }
    
    // =====================================================
    // PROFILE & USER MANAGEMENT
    // =====================================================
    
    public function profile() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        
        if (!empty($search)) {
            $stmt = $this->db->prepare("
                SELECT u.id, u.name, u.email, u.role, u.created_at,
                    CASE WHEN u.role = 'student' THEN s.reg_no 
                         WHEN u.role = 'lecturer' THEN l.staff_id 
                         ELSE NULL END as extra_id
                FROM users u
                LEFT JOIN students s ON u.id = s.user_id
                LEFT JOIN lecturers l ON u.id = l.user_id
                WHERE u.name LIKE :search OR u.email LIKE :search OR u.role LIKE :search
                ORDER BY u.id
            ");
            $stmt->execute([':search' => "%$search%"]);
            $users = $stmt->fetchAll();
        } else {
            $stmt = $this->db->prepare("
                SELECT u.id, u.name, u.email, u.role, u.created_at,
                    CASE WHEN u.role = 'student' THEN s.reg_no 
                         WHEN u.role = 'lecturer' THEN l.staff_id 
                         ELSE NULL END as extra_id
                FROM users u
                LEFT JOIN students s ON u.id = s.user_id
                LEFT JOIN lecturers l ON u.id = l.user_id
                ORDER BY u.id
            ");
            $stmt->execute();
            $users = $stmt->fetchAll();
        }
        
        $this->view('admin/profile', ['users' => $users, 'search' => $search]);
    }
    
    public function updateUser() {
        if (!$this->isPost()) {
            $this->redirect('admin/profile');
            return;
        }
        
        $userId = $this->getPost('user_id');
        $name = $this->getPost('name');
        $email = $this->getPost('email');
        $role = $this->getPost('role');
        
        if (empty($name) || empty($email) || empty($role)) {
            $_SESSION['error'] = "All fields are required!";
            $this->redirect('admin/profile');
            return;
        }
        
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $stmt->execute([':email' => $email, ':id' => $userId]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Email already exists for another user!";
            $this->redirect('admin/profile');
            return;
        }
        
        $stmt = $this->db->prepare("UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id");
        $result = $stmt->execute([':name' => $name, ':email' => $email, ':role' => $role, ':id' => $userId]);
        
        if ($result) {
            $_SESSION['success'] = "User updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update user!";
        }
        
        $this->redirect('admin/profile');
    }
    
    public function resetUserPassword() {
        if (!$this->isPost()) {
            $this->redirect('admin/profile');
            return;
        }
        
        $userId = $this->getPost('user_id');
        $newPassword = $this->getPost('new_password');
        $confirmPassword = $this->getPost('confirm_password');
        
        if (empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = "Password fields cannot be empty!";
            $this->redirect('admin/profile');
            return;
        }
        
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = "Passwords do not match!";
            $this->redirect('admin/profile');
            return;
        }
        
        if (strlen($newPassword) < 4) {
            $_SESSION['error'] = "Password must be at least 4 characters!";
            $this->redirect('admin/profile');
            return;
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        $result = $stmt->execute([':password' => $hashedPassword, ':id' => $userId]);
        
        if ($result) {
            $_SESSION['success'] = "Password reset successfully!";
        } else {
            $_SESSION['error'] = "Failed to reset password!";
        }
        
        $this->redirect('admin/profile');
    }
    
    public function deleteUser() {
        if (!$this->isPost()) {
            $this->redirect('admin/profile');
            return;
        }
        
        $userId = $this->getPost('user_id');
        
        if ($userId == $this->auth->getUserId()) {
            $_SESSION['error'] = "You cannot delete your own account!";
            $this->redirect('admin/profile');
            return;
        }
        
        $stmt = $this->db->prepare("SELECT role FROM users WHERE id = :id");
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $_SESSION['error'] = "User not found!";
            $this->redirect('admin/profile');
            return;
        }
        
        if ($user['role'] == 'admin') {
            $_SESSION['error'] = "Cannot delete another admin user!";
            $this->redirect('admin/profile');
            return;
        }
        
        if ($user['role'] == 'student') {
            $stmt = $this->db->prepare("SELECT id FROM students WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $userId]);
            $student = $stmt->fetch();
            if ($student) {
                $stmt = $this->db->prepare("DELETE FROM attendance WHERE student_id = :student_id");
                $stmt->execute([':student_id' => $student['id']]);
                $stmt = $this->db->prepare("DELETE FROM enrollments WHERE student_id = :student_id");
                $stmt->execute([':student_id' => $student['id']]);
            }
        } elseif ($user['role'] == 'lecturer') {
            $stmt = $this->db->prepare("SELECT id FROM lecturers WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $userId]);
            $lecturer = $stmt->fetch();
            if ($lecturer) {
                $stmt = $this->db->prepare("UPDATE courses SET lecturer_id = NULL WHERE lecturer_id = :lecturer_id");
                $stmt->execute([':lecturer_id' => $lecturer['id']]);
            }
        }
        
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        $result = $stmt->execute([':id' => $userId]);
        
        if ($result) {
            $_SESSION['success'] = "User deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete user!";
        }
        
        $this->redirect('admin/profile');
    }
    
    // =====================================================
    // CHANGE OWN PASSWORD
    // =====================================================
    
    public function changePasswordForm() {
        $this->view('admin/change_password');
    }
    
    public function changePassword() {
        if (!$this->isPost()) {
            $this->redirect('admin/change_password');
            return;
        }
        
        $currentPassword = $this->getPost('current_password');
        $newPassword = $this->getPost('new_password');
        $confirmPassword = $this->getPost('confirm_password');
        
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->execute([':id' => $this->auth->getUserId()]);
        $user = $stmt->fetch();
        
        if (!password_verify($currentPassword, $user['password'])) {
            $_SESSION['error'] = "Current password is incorrect!";
            $this->redirect('admin/change_password');
            return;
        }
        
        if (strlen($newPassword) < 4) {
            $_SESSION['error'] = "New password must be at least 4 characters!";
            $this->redirect('admin/change_password');
            return;
        }
        
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = "New passwords do not match!";
            $this->redirect('admin/change_password');
            return;
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->execute([':password' => $hashedPassword, ':id' => $this->auth->getUserId()]);
        
        $_SESSION['success'] = "Password changed successfully!";
        $this->redirect('admin/change_password');
    }
    
    // =====================================================
    // LOW ATTENDANCE REPORT
    // =====================================================
    
    public function lowAttendance() {
        $attendanceModel = new Attendance();
        $courseModel = new Course();
        $departmentModel = new Department();
        
        $courses = $courseModel->findAll();
        $departments = $departmentModel->findAll();
        $lowAttendanceStudents = $attendanceModel->getLowAttendanceStudents(75);
        
        $this->view('admin/low_attendance', [
            'courses' => $courses,
            'departments' => $departments,
            'students' => $lowAttendanceStudents,
            'threshold' => 75
        ]);
    }
    
    // =====================================================
    // SEND WARNING TO STUDENT
    // =====================================================
    
    public function sendWarning() {
        if (!$this->isPost()) {
            $this->redirect('admin/low_attendance');
            return;
        }
        
        $studentId = $this->getPost('student_id');
        $percentage = $this->getPost('percentage');
        
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.id as user_id
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.id = :student_id
        ");
        $stmt->execute([':student_id' => $studentId]);
        $student = $stmt->fetch();
        
        if ($student) {
            $notificationModel = new Notification();
            
            if ($percentage < 50) {
                $title = "🚨 CRITICAL: Attendance Warning!";
                $message = "Dear {$student['name']}, your attendance has dropped to {$percentage}% which is CRITICAL.";
            } elseif ($percentage < 65) {
                $title = "⚠️ URGENT: Low Attendance Warning";
                $message = "Dear {$student['name']}, your attendance is currently {$percentage}%.";
            } else {
                $title = "⚠️ Attendance Notification";
                $message = "Dear {$student['name']}, your attendance is currently {$percentage}%.";
            }
            
            $result = $notificationModel->createNotification($student['user_id'], $title, $message, 'warning');
            
            if ($result) {
                $_SESSION['success'] = "Warning sent to " . $student['name'];
            } else {
                $_SESSION['error'] = "Failed to send warning";
            }
        } else {
            $_SESSION['error'] = "Student not found!";
        }
        
        $this->redirect('admin/low_attendance');
    }
    
    // =====================================================
    // SEND BULK WARNING
    // =====================================================
    
    public function sendBulkWarning() {
        if (!$this->isPost()) {
            $this->redirect('admin/low_attendance');
            return;
        }
        
        $attendanceModel = new Attendance();
        $lowAttendanceStudents = $attendanceModel->getLowAttendanceStudents(75);
        $successCount = 0;
        $failCount = 0;
        
        foreach ($lowAttendanceStudents as $student) {
            $stmt = $this->db->prepare("SELECT user_id FROM students WHERE id = :student_id");
            $stmt->execute([':student_id' => $student['student_id']]);
            $studentData = $stmt->fetch();
            
            if ($studentData) {
                $notificationModel = new Notification();
                $title = "⚠️ Attendance Warning";
                $message = "Dear {$student['student_name']}, your attendance is currently {$student['percentage']}%.";
                
                $result = $notificationModel->createNotification($studentData['user_id'], $title, $message, 'warning');
                if ($result) {
                    $successCount++;
                } else {
                    $failCount++;
                }
            } else {
                $failCount++;
            }
        }
        
        if ($successCount > 0) {
            $_SESSION['success'] = "Bulk warnings sent! Success: {$successCount}, Failed: {$failCount}";
        } else {
            $_SESSION['error'] = "Failed to send bulk warnings.";
        }
        
        $this->redirect('admin/low_attendance');
    }
    
    // =====================================================
    // SYSTEM SETTINGS
    // =====================================================
    
    public function settings() {
        $this->view('admin/settings');
    }
    
    public function updateSettings() {
        if (!$this->isPost()) {
            $this->redirect('admin/settings');
            return;
        }

        $appName = $this->getPost('app_name');
        $timezone = $this->getPost('timezone');
        $dateFormat = $this->getPost('date_format');
        $language = $this->getPost('language');

        $ok = true;
        if ($appName !== null) $ok = $ok && $this->upsertSetting('app_name', $appName);
        if ($timezone !== null) $ok = $ok && $this->upsertSetting('timezone', $timezone);
        if ($dateFormat !== null) $ok = $ok && $this->upsertSetting('date_format', $dateFormat);
        if ($language !== null) $ok = $ok && $this->upsertSetting('language', $language);

        if ($ok && $timezone) {
            date_default_timezone_set($timezone);
        }

        if ($ok) {
            $_SESSION['success'] = "Settings updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update settings!";
        }

        $this->redirect('admin/settings');
    }
    
    public function updateAttendanceSettings() {
        if (!$this->isPost()) {
            $this->redirect('admin/settings');
            return;
        }

        $lowThreshold = (int)$this->getPost('low_attendance_threshold', 75);
        $criticalThreshold = (int)$this->getPost('critical_threshold', 50);
        $autoWarning = (int)$this->getPost('auto_warning', 1);
        $defaultStatus = $this->getPost('default_status');

        // basic validation
        $lowThreshold = max(0, min(100, $lowThreshold));
        $criticalThreshold = max(0, min(100, $criticalThreshold));
        $autoWarning = $autoWarning ? 1 : 0;
        $allowedStatuses = ['present', 'absent', 'late'];
        if (!in_array($defaultStatus, $allowedStatuses, true)) {
            $defaultStatus = 'present';
        }

        $ok = true;
        $ok = $ok && $this->upsertSetting('low_attendance_threshold', (string)$lowThreshold);
        $ok = $ok && $this->upsertSetting('critical_threshold', (string)$criticalThreshold);
        $ok = $ok && $this->upsertSetting('auto_warning', (string)$autoWarning);
        $ok = $ok && $this->upsertSetting('default_status', (string)$defaultStatus);

        if ($ok) {
            $_SESSION['success'] = "Attendance settings updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update attendance settings!";
        }

        $this->redirect('admin/settings');
    }
    
    // =====================================================
    // PROFILE PICTURE UPLOAD
    // =====================================================
    
    public function uploadProfilePicture() {
        $this->auth->requireRole('admin');

        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $file = $_FILES['profile_picture'];

            // 2MB limit
            $maxSize = 2 * 1024 * 1024;
            if (!empty($file['size']) && (int)$file['size'] > $maxSize) {
                $_SESSION['error'] = "File is too large. Max size is 2MB.";
                $this->redirect('admin/settings');
                return;
            }

            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $file['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed, true)) {
                $_SESSION['error'] = "Only JPG, PNG, and GIF files are allowed!";
                $this->redirect('admin/settings');
                return;
            }

            // Real image validation
            $imageInfo = @getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                $_SESSION['error'] = "Uploaded file is not a valid image.";
                $this->redirect('admin/settings');
                return;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFilename = 'profile_' . $this->auth->getUserId() . '_' . time() . '.' . $ext;
            $uploadPath = $uploadDir . $newFilename;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $_SESSION['profile_pic'] = $newFilename;
                $_SESSION['success'] = "Profile picture uploaded successfully!";
            } else {
                $_SESSION['error'] = "Failed to upload profile picture!";
            }
        } else {
            $_SESSION['error'] = "Please select a file to upload!";
        }

        $this->redirect('admin/settings');
    }
    
    // =====================================================
    // LOGO UPLOAD
    // =====================================================
    
    public function uploadLogo() {
        $this->auth->requireRole('admin');

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $file = $_FILES['logo'];

            // 2MB limit
            $maxSize = 2 * 1024 * 1024;
            if (!empty($file['size']) && (int)$file['size'] > $maxSize) {
                $_SESSION['error'] = "File is too large. Max size is 2MB.";
                $this->redirect('admin/settings');
                return;
            }

            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed, true)) {
                $_SESSION['error'] = "Only JPG, PNG, and GIF files are allowed!";
                $this->redirect('admin/settings');
                return;
            }

            // Real image validation
            $imageInfo = @getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                $_SESSION['error'] = "Uploaded file is not a valid image.";
                $this->redirect('admin/settings');
                return;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // store as logo.png (original code expects logo.png)
            $uploadPath = $uploadDir . 'logo.png';

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $_SESSION['success'] = "System logo uploaded successfully!";
            } else {
                $_SESSION['error'] = "Failed to upload logo!";
            }
        } else {
            $_SESSION['error'] = "Please select a file to upload!";
        }

        $this->redirect('admin/settings');
    }
    
    // =====================================================
    // EMAIL SETTINGS
    // =====================================================
    
    public function updateEmailSettings() {
        if (!$this->isPost()) {
            $this->redirect('admin/settings');
            return;
        }

        $smtpHost = $this->getPost('smtp_host');
        $smtpPort = $this->getPost('smtp_port');
        $smtpUser = $this->getPost('smtp_user');
        $smtpPass = $this->getPost('smtp_pass');
        $senderEmail = $this->getPost('sender_email');

        $ok = true;
        $ok = $ok && $this->upsertSetting('smtp_host', (string)$smtpHost);
        $ok = $ok && $this->upsertSetting('smtp_port', (string)$smtpPort);
        $ok = $ok && $this->upsertSetting('smtp_user', (string)$smtpUser);
        $ok = $ok && $this->upsertSetting('smtp_pass', (string)$smtpPass);
        $ok = $ok && $this->upsertSetting('sender_email', (string)$senderEmail);

        if ($ok) {
            $_SESSION['success'] = "Email settings updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update email settings!";
        }

        $this->redirect('admin/settings');
    }
    
    // =====================================================
    // SECURITY SETTINGS
    // =====================================================
    
    public function updateSecuritySettings() {
        if (!$this->isPost()) {
            $this->redirect('admin/settings');
            return;
        }

        $sessionTimeout = (int)$this->getPost('session_timeout');
        $minPasswordLength = (int)$this->getPost('min_password_length');
        $twoFactor = $this->getPost('two_factor');
        $maxAttempts = (int)$this->getPost('max_attempts');

        // Basic sanitization / defaults
        $sessionTimeout = max(0, $sessionTimeout);
        $minPasswordLength = max(0, $minPasswordLength);
        $maxAttempts = max(0, $maxAttempts);
        $twoFactor = $twoFactor ? 1 : 0;

        $ok = true;
        $ok = $ok && $this->upsertSetting('session_timeout', (string)$sessionTimeout);
        $ok = $ok && $this->upsertSetting('min_password_length', (string)$minPasswordLength);
        $ok = $ok && $this->upsertSetting('two_factor', (string)$twoFactor);
        $ok = $ok && $this->upsertSetting('max_attempts', (string)$maxAttempts);

        if ($ok) {
            $_SESSION['success'] = "Security settings updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update security settings!";
        }

        $this->redirect('admin/settings');
    }

    
    // =====================================================
    // RESET ATTENDANCE DATA
    // =====================================================
    
    public function resetAttendance() {
        $this->auth->requireRole('admin');

        try {
            // Clear ONLY attendance records (no students/lecturers/courses/users).
            $tablesToClear = ['attendance'];

            // If a related attendance log table exists, clear it too.
            // (Keeps this method safe across DB variants.)
            $check = $this->db->prepare("SHOW TABLES LIKE :tbl");
            $check->execute([':tbl' => 'attendance_logs']);
            if ($check->fetch()) {
                $tablesToClear[] = 'attendance_logs';
            }

            $this->db->beginTransaction();

            foreach ($tablesToClear as $tbl) {
                // Use DELETE instead of TRUNCATE for broader compatibility.
                $stmt = $this->db->prepare("DELETE FROM `$tbl`");
                $stmt->execute();
            }

            $this->db->commit();

            $_SESSION['warning'] = "Attendance records reset successfully. System is ready for a new academic year.";
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $_SESSION['error'] = "Failed to reset attendance data.";
        }

        $this->redirect('admin/settings');
    }
    
    // =====================================================
    // FULL SYSTEM RESET
    // =====================================================
    
    public function fullReset() {
        $this->auth->requireRole('admin');
        
        try {
            // Truncate all data tables
            $this->db->prepare("TRUNCATE TABLE attendance")->execute();
            $this->db->prepare("TRUNCATE TABLE enrollments")->execute();
            $this->db->prepare("TRUNCATE TABLE notifications")->execute();
            $this->db->prepare("TRUNCATE TABLE reports")->execute();
            $this->db->prepare("DELETE FROM students")->execute();
            $this->db->prepare("DELETE FROM lecturers")->execute();
            $this->db->prepare("DELETE FROM courses")->execute();
            $this->db->prepare("DELETE FROM users WHERE role != 'admin'")->execute();
            
            echo json_encode(['success' => true, 'message' => 'System reset successfully!']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to reset system!']);
        }
        exit();
    }
    
    // =====================================================
    // VIEW SYSTEM LOGS
    // =====================================================
    
    public function viewLogs() {
        $this->auth->requireRole('admin');

        // Fallback: if logs view template does not exist, reuse an existing page.
        $this->view('admin/settings', ['logs' => []]);
    }
    
    // =====================================================
    // DATABASE BACKUP
    // =====================================================
    
    public function backupDatabase() {
        $this->auth->requireRole('admin');

        // PHP-only (PDO) backup generation.
        // No temporary .sql file is written to the server.
        $backupFile = 'uas_backup_' . date('Y-m-d') . '.sql';

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $backupFile . '"');

        $tables = [];
        $stmt = $this->db->query('SHOW TABLES');
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $out = [];
        $out[] = "-- Database Backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $out[] = "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $createStmt = $this->db->query("SHOW CREATE TABLE `$table`");
            $createRow = $createStmt->fetch(PDO::FETCH_ASSOC);

            $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? '';

            $out[] = "DROP TABLE IF EXISTS `$table`;\n";
            if (!empty($createSql)) {
                $out[] = $createSql . ";\n\n";
            }

            $dataStmt = $this->db->query("SELECT * FROM `$table`");
            $rows = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($rows)) {
                $out[] = "INSERT INTO `$table` VALUES\n";
                $valueLines = [];

                foreach ($rows as $row) {
                    $escapedValues = [];
                    foreach ($row as $value) {
                        if ($value === null) {
                            $escapedValues[] = 'NULL';
                        } else {
                            $escapedValues[] = "'" . addslashes((string)$value) . "'";
                        }
                    }
                    $valueLines[] = '(' . implode(', ', $escapedValues) . ')';
                }

                $out[] = implode(",\n", $valueLines) . ";\n\n";
            }
        }

        $out[] = "SET FOREIGN_KEY_CHECKS=1;\n";

        echo implode('', $out);
        exit();
    }
    
    private function createBackupWithPHP($backupFile) {
        $tables = [];
        $stmt = $this->db->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        $backup = "-- Database Backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $backup .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $table) {
            $stmt = $this->db->query("SHOW CREATE TABLE `$table`");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $backup .= "DROP TABLE IF EXISTS `$table`;\n";
            $backup .= $row['Create Table'] . ";\n\n";
            
            $stmt = $this->db->query("SELECT * FROM `$table`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($rows) > 0) {
                $backup .= "INSERT INTO `$table` VALUES\n";
                $values = [];
                foreach ($rows as $row) {
                    $escapedValues = [];
                    foreach ($row as $value) {
                        if ($value === null) {
                            $escapedValues[] = "NULL";
                        } else {
                            $escapedValues[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $values[] = "(" . implode(", ", $escapedValues) . ")";
                }
                $backup .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        $backup .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $backupFile . '"');
        echo $backup;
        exit();
    }
    
    // =====================================================
    // CLEAR CACHE
    // =====================================================
    
    public function clearCache() {
        $this->auth->requireRole('admin');

        $cacheDir = __DIR__ . '/../../storage/cache';
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        // Delete all files inside storage/cache except hidden files like .gitignore / .htaccess
        $entries = scandir($cacheDir);
        if ($entries !== false) {
            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') continue;

                $fullPath = $cacheDir . DIRECTORY_SEPARATOR . $entry;
                $isHidden = isset($entry[0]) && $entry[0] === '.';

                if ($isHidden) {
                    continue;
                }

                if (is_file($fullPath) || is_link($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        $_SESSION['success'] = "Cache cleared successfully!";

        // Settings view calls this via fetch() and expects JSON.
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'message' => 'Cache cleared successfully!']);
        exit();
    }
    
    private function ensureCacheDirectories() {
        $directories = [__DIR__ . '/../../cache', __DIR__ . '/../../cache/views', __DIR__ . '/../../temp'];
        foreach ($directories as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }
    
    // =====================================================
    // EXPORT STUDENTS TO CSV
    // =====================================================
    
    public function exportStudents() {
        $this->auth->requireRole('admin');
        
        $students = $this->db->query("
            SELECT s.reg_no, u.name, u.email, s.phone, d.name as department_name, c.code as course_code
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN departments d ON s.department_id = d.id
            LEFT JOIN courses c ON s.course_id = c.id
            ORDER BY s.id DESC
        ")->fetchAll();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="students_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['Reg No', 'Full Name', 'Email', 'Phone', 'Department', 'Course']);
        
        foreach ($students as $student) {
            fputcsv($output, [
                $student['reg_no'],
                $student['name'],
                $student['email'],
                $student['phone'],
                $student['department_name'] ?? 'Not Assigned',
                $student['course_code'] ?? 'Not Assigned'
            ]);
        }
        
        fclose($output);
        exit();
    }
    
    // =====================================================
    // EXPORT ATTENDANCE TO CSV
    // =====================================================
    
    public function exportAttendance() {
        $this->auth->requireRole('admin');
        
        $data = $this->db->query("
            SELECT s.reg_no, u.name as student_name, d.name as department_name, 
                   c.code as course_code, a.date, a.status
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN courses c ON a.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            ORDER BY a.date DESC
        ")->fetchAll();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="attendance_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['Reg No', 'Student Name', 'Department', 'Course', 'Date', 'Status']);
        
        foreach ($data as $row) {
            fputcsv($output, [
                $row['reg_no'],
                $row['student_name'],
                $row['department_name'] ?? 'Not Assigned',
                $row['course_code'],
                $row['date'],
                $row['status']
            ]);
        }
        
        fclose($output);
        exit();
    }
}
?>