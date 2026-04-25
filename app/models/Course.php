<?php
require_once __DIR__ . '/../../core/Model.php';

class Course extends Model {
    protected $table = 'courses';
    
    // =====================================================
    // GET ALL COURSES WITH LECTURER DETAILS
    // =====================================================
    
    public function getAllWithLecturer() {
        $stmt = $this->db->prepare("
            SELECT c.*, l.staff_id, u.name as lecturer_name, d.name as department_name
            FROM courses c
            LEFT JOIN lecturers l ON c.lecturer_id = l.id
            LEFT JOIN users u ON l.user_id = u.id
            LEFT JOIN departments d ON c.department_id = d.id
            ORDER BY c.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET COURSES BY LECTURER
    // =====================================================
    
    public function getByLecturer($lecturerId) {
        $stmt = $this->db->prepare("
            SELECT c.*, d.name as department_name
            FROM courses c
            LEFT JOIN departments d ON c.department_id = d.id
            WHERE c.lecturer_id = :lecturer_id
        ");
        $stmt->execute([':lecturer_id' => $lecturerId]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET STUDENTS ENROLLED IN A COURSE
    // =====================================================
    
    public function getStudents($courseId) {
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
    
    // =====================================================
    // CREATE COURSE (WITH DEPARTMENT)
    // =====================================================
    
    public function createCourse($data) {
        $stmt = $this->db->prepare("
            INSERT INTO courses (code, name, credit_hours, lecturer_id, department_id) 
            VALUES (:code, :name, :credit_hours, :lecturer_id, :department_id)
        ");
        return $stmt->execute([
            ':code' => $data['code'],
            ':name' => $data['name'],
            ':credit_hours' => $data['credit_hours'],
            ':lecturer_id' => $data['lecturer_id'] ?? null,
            ':department_id' => $data['department_id'] ?? null
        ]);
    }
    
    // =====================================================
    // UPDATE COURSE (WITH DEPARTMENT)
    // =====================================================
    
    public function updateCourse($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE courses SET 
                code = :code, 
                name = :name, 
                credit_hours = :credit_hours,
                lecturer_id = :lecturer_id,
                department_id = :department_id
            WHERE id = :id
        ");
        return $stmt->execute([
            ':code' => $data['code'],
            ':name' => $data['name'],
            ':credit_hours' => $data['credit_hours'],
            ':lecturer_id' => $data['lecturer_id'] ?? null,
            ':department_id' => $data['department_id'] ?? null,
            ':id' => $id
        ]);
    }
    
    // =====================================================
    // DELETE COURSE (WITH RELATED RECORDS)
    // =====================================================
    
    public function deleteCourse($id) {
        try {
            // Delete enrollments first
            $stmt = $this->db->prepare("DELETE FROM enrollments WHERE course_id = :course_id");
            $stmt->execute([':course_id' => $id]);
            
            // Delete attendance records
            $stmt = $this->db->prepare("DELETE FROM attendance WHERE course_id = :course_id");
            $stmt->execute([':course_id' => $id]);
            
            // Delete course
            return $this->delete($id);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // =====================================================
    // GET COURSE WITH FULL DETAILS (FOR VIEW COURSE)
    // =====================================================
    
    public function getCourseWithDetails($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, 
                   u.name as lecturer_name, 
                   l.staff_id,
                   d.name as department_name,
                   d.code as department_code
            FROM courses c
            LEFT JOIN lecturers l ON c.lecturer_id = l.id
            LEFT JOIN users u ON l.user_id = u.id
            LEFT JOIN departments d ON c.department_id = d.id
            WHERE c.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // GET COURSE BY CODE
    // =====================================================
    
    public function getByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE code = :code");
        $stmt->execute([':code' => $code]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // GET COURSES BY DEPARTMENT
    // =====================================================
    
    public function getCoursesByDepartment($departmentId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.name as lecturer_name
            FROM courses c
            LEFT JOIN lecturers l ON c.lecturer_id = l.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE c.department_id = :department_id
            ORDER BY c.code
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // COUNT COURSES BY DEPARTMENT
    // =====================================================
    
    public function countCoursesByDepartment($departmentId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM courses WHERE department_id = :department_id
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetch()['count'];
    }
    
    // =====================================================
    // GET ENROLLMENT COUNT FOR A COURSE
    // =====================================================
    
    public function getEnrollmentCount($courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM enrollments WHERE course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetch()['count'];
    }
    
    // =====================================================
    // CHECK IF COURSE HAS ATTENDANCE RECORDS
    // =====================================================
    
    public function hasAttendanceRecords($courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM attendance WHERE course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetch()['count'] > 0;
    }
    
    // =====================================================
    // GET COURSE STATISTICS
    // =====================================================
    
    public function getCourseStatistics($courseId) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(DISTINCT a.student_id) as total_students,
                COUNT(a.id) as total_attendance,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as average_attendance
            FROM attendance a
            WHERE a.course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // GET COURSES WITH LOW ATTENDANCE
    // =====================================================
    
    public function getCoursesWithLowAttendance($threshold = 75) {
        $stmt = $this->db->prepare("
            SELECT 
                c.id,
                c.code,
                c.name,
                COUNT(a.id) as total_records,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as attendance_percentage
            FROM courses c
            LEFT JOIN attendance a ON c.id = a.course_id
            GROUP BY c.id
            HAVING attendance_percentage < :threshold OR attendance_percentage IS NULL
            ORDER BY attendance_percentage ASC
        ");
        $stmt->execute([':threshold' => $threshold]);
        return $stmt->fetchAll();
    }
}
?>