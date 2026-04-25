<?php
require_once __DIR__ . '/../../core/Model.php';

class Student extends Model {
    protected $table = 'students';
    
    // =====================================================
    // GET ALL STUDENTS WITH DETAILS (INCLUDING DEPARTMENT)
    // =====================================================
    
    public function getAllWithDetails() {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at as joined_at, 
                   c.code as course_code, c.name as course_name,
                   d.name as department_name, d.code as department_code
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            ORDER BY s.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET STUDENT BY USER ID
    // =====================================================
    
    public function getByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // GET STUDENT BY ID WITH FULL DETAILS
    // =====================================================
    
    public function getStudentWithDetails($studentId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at as registered_date,
                   c.code as course_code, c.name as course_name,
                   d.name as department_name, d.code as department_code
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            WHERE s.id = :id
        ");
        $stmt->execute([':id' => $studentId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // CREATE STUDENT WITH USER ACCOUNT (WITH DEPARTMENT)
    // =====================================================
    
    public function createWithUser($data) {
        try {
            $this->db->beginTransaction();
            
            // Create user account
            $userStmt = $this->db->prepare("
                INSERT INTO users (name, email, password, role) 
                VALUES (:name, :email, :password, 'student')
            ");
            $userStmt->execute([
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':password' => password_hash($data['reg_no'], PASSWORD_DEFAULT)
            ]);
            $userId = $this->db->lastInsertId();
            
            // Create student record with department
            $studentStmt = $this->db->prepare("
                INSERT INTO students (user_id, reg_no, phone, course_id, department_id) 
                VALUES (:user_id, :reg_no, :phone, :course_id, :department_id)
            ");
            $studentStmt->execute([
                ':user_id' => $userId,
                ':reg_no' => $data['reg_no'],
                ':phone' => $data['phone'] ?? '',
                ':course_id' => $data['course_id'] ?? null,
                ':department_id' => $data['department_id'] ?? null
            ]);
            $studentId = $this->db->lastInsertId();
            
            // If course is selected, create enrollment
            if (!empty($data['course_id'])) {
                $enrollStmt = $this->db->prepare("
                    INSERT INTO enrollments (student_id, course_id) 
                    VALUES (:student_id, :course_id)
                ");
                $enrollStmt->execute([
                    ':student_id' => $studentId,
                    ':course_id' => $data['course_id']
                ]);
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    // =====================================================
    // UPDATE STUDENT (WITH DEPARTMENT)
    // =====================================================
    
    public function updateStudent($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE students SET 
                    reg_no = :reg_no,
                    phone = :phone,
                    course_id = :course_id,
                    department_id = :department_id
                WHERE id = :id
            ");
            $result = $stmt->execute([
                ':reg_no' => $data['reg_no'],
                ':phone' => $data['phone'],
                ':course_id' => $data['course_id'] ?? null,
                ':department_id' => $data['department_id'] ?? null,
                ':id' => $id
            ]);
            
            // Also update user name and email
            $student = $this->findById($id);
            if ($student) {
                $userStmt = $this->db->prepare("
                    UPDATE users SET 
                        name = :name,
                        email = :email
                    WHERE id = :user_id
                ");
                $userStmt->execute([
                    ':name' => $data['name'],
                    ':email' => $data['email'],
                    ':user_id' => $student['user_id']
                ]);
            }
            
            return $result;
        } catch (Exception $e) {
            return false;
        }
    }
    
    // =====================================================
    // DELETE STUDENT WITH USER
    // =====================================================
    
    public function deleteWithUser($id) {
        try {
            $student = $this->findById($id);
            if ($student) {
                // Delete enrollments first
                $stmt = $this->db->prepare("DELETE FROM enrollments WHERE student_id = :student_id");
                $stmt->execute([':student_id' => $id]);
                
                // Delete attendance records
                $stmt = $this->db->prepare("DELETE FROM attendance WHERE student_id = :student_id");
                $stmt->execute([':student_id' => $id]);
                
                // Delete user (cascade will delete student)
                $stmt = $this->db->prepare("DELETE FROM users WHERE id = :user_id");
                $stmt->execute([':user_id' => $student['user_id']]);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    // =====================================================
    // GET ATTENDANCE PERCENTAGE
    // =====================================================
    
    public function getAttendancePercentage($studentId) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                ROUND((SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as percentage
            FROM attendance
            WHERE student_id = :student_id
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // SEARCH STUDENTS (WITH DEPARTMENT)
    // =====================================================
    
    public function searchStudents($keyword) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at as joined_at, 
                   c.code as course_code, d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            WHERE u.name LIKE :keyword 
               OR u.email LIKE :keyword 
               OR s.reg_no LIKE :keyword
               OR s.phone LIKE :keyword
               OR d.name LIKE :keyword
            ORDER BY s.id DESC
        ");
        $stmt->execute([':keyword' => "%$keyword%"]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // COUNT STUDENTS BY COURSE
    // =====================================================
    
    public function countStudentsByCourse($courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM students WHERE course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetch()['count'];
    }
    
    // =====================================================
    // COUNT STUDENTS BY DEPARTMENT
    // =====================================================
    
    public function countStudentsByDepartment($departmentId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM students WHERE department_id = :department_id
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetch()['count'];
    }
    
    // =====================================================
    // GET STUDENTS WITH LOW ATTENDANCE
    // =====================================================
    
    public function getStudentsWithLowAttendance($threshold = 75, $departmentId = null) {
        $sql = "
            SELECT 
                s.id,
                s.reg_no,
                u.name as student_name,
                d.name as department_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN departments d ON s.department_id = d.id
            LEFT JOIN attendance a ON s.id = a.student_id
        ";
        
        if ($departmentId) {
            $sql .= " WHERE s.department_id = :department_id";
        }
        
        $sql .= " GROUP BY s.id
                  HAVING percentage < :threshold OR percentage IS NULL
                  ORDER BY percentage ASC";
        
        $stmt = $this->db->prepare($sql);
        $params = [':threshold' => $threshold];
        if ($departmentId) {
            $params[':department_id'] = $departmentId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET STUDENTS BY DEPARTMENT
    // =====================================================
    
    public function getStudentsByDepartment($departmentId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at as joined_at
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.department_id = :department_id
            ORDER BY u.name ASC
        ");
        $stmt->execute([':department_id' => $departmentId]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET STUDENTS BY COURSE
    // =====================================================
    
    public function getStudentsByCourse($courseId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.course_id = :course_id
            ORDER BY u.name ASC
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET ATTENDANCE SUMMARY BY COURSE
    // =====================================================
    
    public function getAttendanceSummary($studentId) {
        $stmt = $this->db->prepare("
            SELECT 
                c.id as course_id,
                c.code as course_code,
                c.name as course_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
            FROM attendance a
            JOIN courses c ON a.course_id = c.id
            WHERE a.student_id = :student_id
            GROUP BY c.id
            ORDER BY c.code
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET RECENT STUDENTS (FOR DASHBOARD)
    // =====================================================
    
    public function getRecentStudents($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.name, u.email, u.created_at as joined_at, 
                   c.code as course_code, d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            ORDER BY s.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET STUDENTS WITH NO ATTENDANCE
    // =====================================================
    
    public function getStudentsWithNoAttendance() {
        $stmt = $this->db->prepare("
            SELECT s.id, s.reg_no, u.name, u.email, d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN departments d ON s.department_id = d.id
            LEFT JOIN attendance a ON s.id = a.student_id
            WHERE a.id IS NULL
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET DASHBOARD STATISTICS
    // =====================================================
    
    public function getDashboardStats($studentId) {
        $attendance = $this->getAttendancePercentage($studentId);
        $student = $this->findById($studentId);
        
        return [
            'total_attendance' => $attendance['percentage'] ?? 0,
            'present_days' => $attendance['present'] ?? 0,
            'total_classes' => $attendance['total'] ?? 0,
            'late_days' => $attendance['late'] ?? 0,
            'department_id' => $student['department_id'] ?? null
        ];
    }
    
    // =====================================================
    // GET STUDENTS FOR API (JSON RESPONSE)
    // =====================================================
    
    public function getStudentsForApi($limit = 100) {
        $stmt = $this->db->prepare("
            SELECT s.id, s.reg_no, u.name, u.email, s.phone, 
                   c.code as course_code, d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN courses c ON s.course_id = c.id
            LEFT JOIN departments d ON s.department_id = d.id
            ORDER BY s.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // COUNT TOTAL STUDENTS
    // =====================================================
    
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM students");
        return $stmt->fetch()['count'];
    }
}
?>