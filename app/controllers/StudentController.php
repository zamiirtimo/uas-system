<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Notification.php';

class StudentController extends Controller {
    private $studentId;
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireRole('student');
        
        $studentModel = new Student();
        $student = $studentModel->getByUserId($this->auth->getUserId());
        $this->studentId = $student['id'] ?? null;
    }
    
    // =====================================================
    // STUDENT DASHBOARD
    // =====================================================
    
    public function dashboard() {
        $attendanceModel = new Attendance();
        $attendanceRecords = $attendanceModel->getAttendanceByStudent($this->studentId);
        
        // Calculate statistics
        $total = count($attendanceRecords);
        $present = 0;
        foreach ($attendanceRecords as $record) {
            if ($record['status'] === 'present') $present++;
        }
        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
        
        // Get unread notification count for badge
        $notificationModel = new Notification();
        $unreadCount = $notificationModel->getUnreadCount($this->auth->getUserId());
        
        $this->view('student/dashboard', [
            'attendance_records' => $attendanceRecords,
            'total_classes' => $total,
            'present_days' => $present,
            'percentage' => $percentage,
            'unreadCount' => $unreadCount
        ]);
    }
    
    // =====================================================
    // NOTIFICATIONS MANAGEMENT
    // =====================================================
    
    /**
     * Display all notifications for the student
     */
    public function notifications() {
        $notificationModel = new Notification();
        
        $userId = $this->auth->getUserId();
        $notifications = $notificationModel->getUserNotifications($userId);
        $unreadCount = $notificationModel->getUnreadCount($userId);
        
        $this->view('student/notifications', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }
    
    /**
     * Mark a single notification as read
     */
    public function markNotificationRead() {
        if (!$this->isPost()) {
            $this->redirect('student/notifications');
            return;
        }
        
        $notificationId = $this->getPost('notification_id');
        
        $notificationModel = new Notification();
        $result = $notificationModel->markAsRead($notificationId, $this->auth->getUserId());
        
        if ($result) {
            $_SESSION['success'] = "Notification marked as read.";
        } else {
            $_SESSION['error'] = "Failed to mark notification as read.";
        }
        
        $this->redirect('student/notifications');
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsRead() {
        $notificationModel = new Notification();
        $result = $notificationModel->markAllAsRead($this->auth->getUserId());
        
        if ($result) {
            $_SESSION['success'] = "All notifications marked as read.";
        } else {
            $_SESSION['error'] = "Failed to mark notifications as read.";
        }
        
        $this->redirect('student/notifications');
    }
    
    /**
     * Get unread notification count (for AJAX)
     */
    public function getUnreadCount() {
        $notificationModel = new Notification();
        $unreadCount = $notificationModel->getUnreadCount($this->auth->getUserId());
        
        header('Content-Type: application/json');
        echo json_encode(['count' => $unreadCount]);
        exit();
    }
    
    // =====================================================
    // STUDENT PROFILE (Optional)
    // =====================================================
    
    /**
     * Show student profile
     */
    public function profile() {
        $studentModel = new Student();
        $student = $studentModel->getByUserId($this->auth->getUserId());
        
        // Get student details with user info
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.id = :student_id
        ");
        $stmt->execute([':student_id' => $this->studentId]);
        $studentDetails = $stmt->fetch();
        
        $this->view('student/profile', ['student' => $studentDetails]);
    }
}
?>