<?php
require_once __DIR__ . '/../../core/Model.php';

class Lecturer extends Model {
    protected $table = 'lecturers';
    
    // =====================================================
    // GET ALL LECTURERS WITH USER DETAILS
    // =====================================================
    
    public function getAllWithUser() {
        $stmt = $this->db->prepare("
            SELECT l.*, u.name, u.email, u.created_at
            FROM lecturers l
            JOIN users u ON l.user_id = u.id
            ORDER BY l.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET LECTURER BY USER ID
    // =====================================================
    
    public function getByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM lecturers WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // GET LECTURER WITH FULL DETAILS (FOR VIEW)
    // =====================================================
    
    public function getLecturerWithDetails($id) {
        $stmt = $this->db->prepare("
            SELECT l.*, u.name, u.email, u.created_at
            FROM lecturers l
            JOIN users u ON l.user_id = u.id
            WHERE l.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // CREATE LECTURER WITH USER ACCOUNT
    // =====================================================
    
    public function createWithUser($data) {
        try {
            $this->db->beginTransaction();
            
            $userStmt = $this->db->prepare("
                INSERT INTO users (name, email, password, role) 
                VALUES (:name, :email, :password, 'lecturer')
            ");
            $userStmt->execute([
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':password' => password_hash($data['staff_id'], PASSWORD_DEFAULT)
            ]);
            $userId = $this->db->lastInsertId();
            
            $lecturerStmt = $this->db->prepare("
                INSERT INTO lecturers (user_id, staff_id, department, phone) 
                VALUES (:user_id, :staff_id, :department, :phone)
            ");
            $lecturerStmt->execute([
                ':user_id' => $userId,
                ':staff_id' => $data['staff_id'],
                ':department' => $data['department'] ?? '',
                ':phone' => $data['phone'] ?? ''
            ]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    // =====================================================
    // UPDATE LECTURER (WITH USER ACCOUNT)
    // =====================================================
    
    public function updateLecturer($id, $data) {
        try {
            $this->db->beginTransaction();
            
            // Update lecturer table
            $stmt = $this->db->prepare("
                UPDATE lecturers SET 
                    staff_id = :staff_id,
                    department = :department,
                    phone = :phone
                WHERE id = :id
            ");
            $stmt->execute([
                ':staff_id' => $data['staff_id'],
                ':department' => $data['department'],
                ':phone' => $data['phone'],
                ':id' => $id
            ]);
            
            // Get user_id from lecturer
            $lecturer = $this->findById($id);
            if ($lecturer) {
                // Update users table
                $userStmt = $this->db->prepare("
                    UPDATE users SET 
                        name = :name,
                        email = :email
                    WHERE id = :user_id
                ");
                $userStmt->execute([
                    ':name' => $data['name'],
                    ':email' => $data['email'],
                    ':user_id' => $lecturer['user_id']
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
    // DELETE LECTURER WITH USER ACCOUNT
    // =====================================================
    
    public function deleteWithUser($id) {
        try {
            $lecturer = $this->findById($id);
            if ($lecturer) {
                // First update courses to remove lecturer reference
                $stmt = $this->db->prepare("UPDATE courses SET lecturer_id = NULL WHERE lecturer_id = :lecturer_id");
                $stmt->execute([':lecturer_id' => $id]);
                
                // Delete user (cascade will delete lecturer)
                $stmt = $this->db->prepare("DELETE FROM users WHERE id = :user_id");
                $stmt->execute([':user_id' => $lecturer['user_id']]);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    // =====================================================
    // GET LECTURERS BY DEPARTMENT
    // =====================================================
    
    public function getLecturersByDepartment($department) {
        $stmt = $this->db->prepare("
            SELECT l.*, u.name, u.email
            FROM lecturers l
            JOIN users u ON l.user_id = u.id
            WHERE l.department LIKE :department
            ORDER BY u.name ASC
        ");
        $stmt->execute([':department' => "%$department%"]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // COUNT LECTURERS BY DEPARTMENT
    // =====================================================
    
    public function countLecturersByDepartment($department) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM lecturers WHERE department = :department
        ");
        $stmt->execute([':department' => $department]);
        return $stmt->fetch()['count'];
    }
    
    // =====================================================
    // GET LECTURER STATISTICS
    // =====================================================
    
    public function getLecturerStatistics($lecturerId) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(DISTINCT c.id) as total_courses,
                COUNT(DISTINCT e.student_id) as total_students,
                COUNT(DISTINCT a.id) as total_attendance_records
            FROM lecturers l
            LEFT JOIN courses c ON l.id = c.lecturer_id
            LEFT JOIN enrollments e ON c.id = e.course_id
            LEFT JOIN attendance a ON c.id = a.course_id
            WHERE l.id = :lecturer_id
        ");
        $stmt->execute([':lecturer_id' => $lecturerId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // SEARCH LECTURERS
    // =====================================================
    
    public function searchLecturers($keyword) {
        $stmt = $this->db->prepare("
            SELECT l.*, u.name, u.email
            FROM lecturers l
            JOIN users u ON l.user_id = u.id
            WHERE u.name LIKE :keyword 
               OR u.email LIKE :keyword 
               OR l.staff_id LIKE :keyword
               OR l.department LIKE :keyword
            ORDER BY u.name ASC
        ");
        $stmt->execute([':keyword' => "%$keyword%"]);
        return $stmt->fetchAll();
    }
    
    // =====================================================
    // GET LECTURER BY STAFF ID
    // =====================================================
    
    public function getByStaffId($staffId) {
        $stmt = $this->db->prepare("SELECT * FROM lecturers WHERE staff_id = :staff_id");
        $stmt->execute([':staff_id' => $staffId]);
        return $stmt->fetch();
    }
    
    // =====================================================
    // CHECK IF LECTURER HAS COURSES
    // =====================================================
    
    public function hasCourses($lecturerId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM courses WHERE lecturer_id = :lecturer_id
        ");
        $stmt->execute([':lecturer_id' => $lecturerId]);
        return $stmt->fetch()['count'] > 0;
    }
}
?>