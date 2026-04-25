<?php
require_once __DIR__ . '/../../core/Model.php';

class Attendance extends Model {
    protected $table = 'attendance';
    
    /**
     * Record or update attendance for a student
     */
    public function recordAttendance($data) {
        // Check if attendance already exists for this student, course, and date
        $checkStmt = $this->db->prepare("
            SELECT id FROM attendance 
            WHERE student_id = :student_id AND course_id = :course_id AND date = :date
        ");
        $checkStmt->execute([
            ':student_id' => $data['student_id'],
            ':course_id' => $data['course_id'],
            ':date' => $data['date']
        ]);
        
        if ($checkStmt->fetch()) {
            // Update existing
            $stmt = $this->db->prepare("
                UPDATE attendance 
                SET status = :status, recorded_by = :recorded_by, time = :time
                WHERE student_id = :student_id AND course_id = :course_id AND date = :date
            ");
        } else {
            // Insert new
            $stmt = $this->db->prepare("
                INSERT INTO attendance (student_id, course_id, date, time, status, recorded_by)
                VALUES (:student_id, :course_id, :date, :time, :status, :recorded_by)
            ");
        }
        
        return $stmt->execute([
            ':student_id' => $data['student_id'],
            ':course_id' => $data['course_id'],
            ':date' => $data['date'],
            ':time' => date('H:i:s'),
            ':status' => $data['status'],
            ':recorded_by' => $data['recorded_by']
        ]);
    }
    
    /**
     * Get attendance records by course
     */
    public function getAttendanceByCourse($courseId) {
        $stmt = $this->db->prepare("
            SELECT a.*, s.reg_no, u.name as student_name, a.status
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE a.course_id = :course_id
            ORDER BY a.date DESC
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get attendance records by student
     */
    public function getAttendanceByStudent($studentId) {
        $stmt = $this->db->prepare("
            SELECT a.*, c.code as course_code, c.name as course_name
            FROM attendance a
            JOIN courses c ON a.course_id = c.id
            WHERE a.student_id = :student_id
            ORDER BY a.date DESC
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get attendance records by specific date
     */
    public function getAttendanceByDate($date) {
        $stmt = $this->db->prepare("
            SELECT a.*, s.reg_no, u.name as student_name, c.code as course_code
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN courses c ON a.course_id = c.id
            WHERE a.date = :date
            ORDER BY a.course_id, a.student_id
        ");
        $stmt->execute([':date' => $date]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get attendance summary (overall or by course)
     */
    public function getAttendanceSummary($courseId = null) {
        $sql = "
            SELECT 
                COUNT(DISTINCT a.student_id) as total_students,
                COUNT(*) as total_records,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as overall_percentage
            FROM attendance a
        ";
        
        if ($courseId) {
            $sql .= " WHERE a.course_id = :course_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':course_id' => $courseId]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetch();
    }
    
    /**
     * Get detailed attendance report for a course
     */
    public function getAttendanceReport($courseId) {
        $stmt = $this->db->prepare("
            SELECT 
                s.reg_no,
                u.name as student_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE a.course_id = :course_id
            GROUP BY s.id
            ORDER BY percentage DESC
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get attendance percentage for a student (overall or by course)
     */
    public function getStudentAttendancePercentage($studentId, $courseId = null) {
        $sql = "
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                ROUND((SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as percentage
            FROM attendance
            WHERE student_id = :student_id
        ";
        
        if ($courseId) {
            $sql .= " AND course_id = :course_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':student_id' => $studentId, ':course_id' => $courseId]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':student_id' => $studentId]);
        }
        
        return $stmt->fetch();
    }
    
    /**
     * Get weekly attendance data for charts (LAST 7 DAYS)
     */
    public function getWeeklyAttendance() {
        $weeklyData = [];
        
        // Get last 7 days (from 6 days ago to today)
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('l', strtotime($date));
            
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                    ROUND((SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as percentage
                FROM attendance
                WHERE date = :date
            ");
            $stmt->execute([':date' => $date]);
            $result = $stmt->fetch();
            
            $weeklyData[] = [
                'day' => substr($dayName, 0, 3), // Mon, Tue, Wed, etc.
                'full_day' => $dayName,
                'date' => $date,
                'percentage' => $result['percentage'] ?? 0,
                'present' => $result['present'] ?? 0,
                'late' => $result['late'] ?? 0,
                'absent' => $result['absent'] ?? 0,
                'total' => $result['total'] ?? 0
            ];
        }
        
        return $weeklyData;
    }
    
    /**
     * Get monthly attendance summary (for reports)
     */
    public function getMonthlyAttendance($year, $month) {
        $stmt = $this->db->prepare("
            SELECT 
                DATE(a.date) as date,
                COUNT(*) as total_records,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as daily_percentage
            FROM attendance a
            WHERE YEAR(a.date) = :year AND MONTH(a.date) = :month
            GROUP BY DATE(a.date)
            ORDER BY a.date ASC
        ");
        $stmt->execute([':year' => $year, ':month' => $month]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get low attendance students (below threshold)
     */
    public function getLowAttendanceStudents($threshold = 75, $courseId = null) {
        $sql = "
            SELECT 
                s.id as student_id,
                s.reg_no,
                u.name as student_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
        ";
        
        if ($courseId) {
            $sql .= " WHERE a.course_id = :course_id";
        }
        
        $sql .= " GROUP BY s.id
                  HAVING percentage < :threshold
                  ORDER BY percentage ASC";
        
        $stmt = $this->db->prepare($sql);
        $params = [':threshold' => $threshold];
        if ($courseId) {
            $params[':course_id'] = $courseId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get attendance statistics by course
     */
    public function getCourseAttendanceStats() {
        $stmt = $this->db->prepare("
            SELECT 
                c.id,
                c.code,
                c.name,
                COUNT(DISTINCT a.student_id) as total_students,
                COUNT(a.id) as total_records,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as average_attendance
            FROM courses c
            LEFT JOIN attendance a ON c.id = a.course_id
            GROUP BY c.id
            ORDER BY average_attendance DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Check if attendance already recorded for a student on a specific date
     */
    public function hasAttendanceRecord($studentId, $courseId, $date) {
        $stmt = $this->db->prepare("
            SELECT id FROM attendance 
            WHERE student_id = :student_id AND course_id = :course_id AND date = :date
        ");
        $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
            ':date' => $date
        ]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Delete attendance record
     */
    public function deleteAttendance($id) {
        $stmt = $this->db->prepare("DELETE FROM attendance WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Get attendance count by status for a course
     */
    public function getAttendanceCountByStatus($courseId, $status, $startDate = null, $endDate = null) {
        $sql = "SELECT COUNT(*) as count FROM attendance WHERE course_id = :course_id AND status = :status";
        $params = [':course_id' => $courseId, ':status' => $status];
        
        if ($startDate) {
            $sql .= " AND date >= :start_date";
            $params[':start_date'] = $startDate;
        }
        if ($endDate) {
            $sql .= " AND date <= :end_date";
            $params[':end_date'] = $endDate;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['count'];
    }
}
?>