<?php
require_once __DIR__ . '/../../core/Model.php';

class Enrollment extends Model {
    protected $table = 'enrollments';
    
    public function enrollStudent($studentId, $courseId) {
        // Check if already enrolled
        $stmt = $this->db->prepare("
            SELECT id FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        ");
        $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId
        ]);
        
        if ($stmt->fetch()) {
            return false;
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO enrollments (student_id, course_id) 
            VALUES (:student_id, :course_id)
        ");
        return $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId
        ]);
    }
    
    public function unenrollStudent($studentId, $courseId) {
        $stmt = $this->db->prepare("
            DELETE FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        ");
        return $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId
        ]);
    }
    
    public function getStudentCourses($studentId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.name as lecturer_name
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            LEFT JOIN lecturers l ON c.lecturer_id = l.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE e.student_id = :student_id
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }
    
    public function getCourseStudents($courseId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name as student_name
            FROM enrollments e
            JOIN students s ON e.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE e.course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }
    
    public function isEnrolled($studentId, $courseId) {
        $stmt = $this->db->prepare("
            SELECT id FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        ");
        $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId
        ]);
        return $stmt->fetch() !== false;
    }
    
    public function getEnrollmentCount($courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM enrollments WHERE course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetch()['count'];
    }
}
?>