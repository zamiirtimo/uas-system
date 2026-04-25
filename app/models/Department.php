<?php
require_once __DIR__ . '/../../core/Model.php';

class Department extends Model {
    protected $table = 'departments';
    
    public function getAllWithCounts() {
        $stmt = $this->db->prepare("
            SELECT d.*, 
                   COUNT(DISTINCT c.id) as course_count,
                   COUNT(DISTINCT s.id) as student_count
            FROM departments d
            LEFT JOIN courses c ON d.id = c.department_id
            LEFT JOIN students s ON d.id = s.department_id
            GROUP BY d.id
            ORDER BY d.name
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getCourses($departmentId) {
        $stmt = $this->db->prepare("
            SELECT * FROM courses WHERE department_id = :department_id
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetchAll();
    }
    
    public function getStudents($departmentId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.department_id = :department_id
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetchAll();
    }
    
    public function getStatistics($departmentId) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(DISTINCT s.id) as total_students,
                COUNT(DISTINCT c.id) as total_courses,
                COUNT(DISTINCT a.id) as total_attendance,
                ROUND(AVG(CASE WHEN a.status = 'present' THEN 100 ELSE 0 END), 2) as avg_attendance
            FROM departments d
            LEFT JOIN students s ON d.id = s.department_id
            LEFT JOIN courses c ON d.id = c.department_id
            LEFT JOIN attendance a ON s.id = a.student_id
            WHERE d.id = :department_id
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetch();
    }
}
?>