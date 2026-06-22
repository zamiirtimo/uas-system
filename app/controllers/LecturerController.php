<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Lecturer.php';
require_once __DIR__ . '/../models/Student.php';

class LecturerController extends Controller {
    private $lecturerId;
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireRole('lecturer');
        
        $lecturerModel = new Lecturer();
        $lecturer = $lecturerModel->getByUserId($this->auth->getUserId());
        $this->lecturerId = $lecturer['id'] ?? null;
    }
    
    public function dashboard() {
        $courseModel = new Course();
        $courses = $courseModel->getByLecturer($this->lecturerId);
        
        // Calculate total students across all courses
        $totalStudents = 0;
        foreach ($courses as $course) {
            $enrollmentModel = new Enrollment();
            $totalStudents += $enrollmentModel->getEnrollmentCount($course['id']);
        }
        
        $this->view('lecturer/dashboard', [
            'courses' => $courses,
            'total_students' => $totalStudents,
            'lecturer_id' => $this->lecturerId
        ]);
    }
    
    public function attendance() {
        // Get course_id from GET parameter (query string)
        $courseId = isset($_GET['course_id']) ? $_GET['course_id'] : null;
        $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
        
        // Also check POST for form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $courseId = isset($_POST['course_id']) ? $_POST['course_id'] : $courseId;
            $date = isset($_POST['date']) ? $_POST['date'] : $date;
        }
        
        $courseModel = new Course();
        $courses = $courseModel->getByLecturer($this->lecturerId);
        
        $students = [];
        $existingAttendance = [];
        
        if ($courseId) {
            // Get students enrolled in this course
            $students = $courseModel->getStudents($courseId);
            
            // Get existing attendance for this date
            // Use the same column name that Attendance model writes to.
            // If your DB schema still uses `date`, update it (preferred) rather than changing code.
            $stmt = $this->db->prepare("
                SELECT student_id, status FROM attendance 
                WHERE course_id = :course_id AND date = :date
            ");
            $stmt->execute([':course_id' => $courseId, ':date' => $date]);
            while ($row = $stmt->fetch()) {
                $existingAttendance[$row['student_id']] = $row['status'];
            }
        }
        
        // Handle POST request (save attendance)
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['attendance'])) {
            $attendanceModel = new Attendance();
            $attendanceData = $_POST['attendance'];
            $date = $_POST['date'];
            $courseId = $_POST['course_id'];
            
            foreach ($attendanceData as $studentId => $status) {
                $attendanceModel->recordAttendance([
                    'student_id' => $studentId,
                    'course_id' => $courseId,
                    'attendance_date' => $date,
                    'status' => $status,
                    'lecturer_id' => $this->lecturerId
                ]);
            }
            
            $_SESSION['success'] = "Attendance recorded successfully!";
            header('Location: ' . BASE_URL . 'lecturer/attendance?course_id=' . $courseId . '&date=' . $date);
            exit();
        }
        
        $this->view('lecturer/attendance', [
            'courses' => $courses,
            'selected_course' => $courseId,
            'selected_date' => $date,
            'students' => $students,
            'existing_attendance' => $existingAttendance,
            'lecturer_id' => $this->lecturerId
        ]);
    }
}
?>