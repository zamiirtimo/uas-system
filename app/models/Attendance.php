<?php
require_once __DIR__ . '/../../core/Model.php';

class Attendance extends Model {
    protected $table = 'attendance';

    private function normalizeStatus($status): string {
        $status = trim((string)$status);
        $lower = strtolower($status);
        return match ($lower) {
            'present' => 'Present',
            'late' => 'Late',
            'absent' => 'Absent',
            default => 'Present'
        };
    }

    /**
     * Record or update attendance for a student.
     * Uniqueness is enforced by UNIQUE(student_id, course_id, attendance_date).
     */
    public function recordAttendance($data) {
        $studentId = (int)$data['student_id'];
        $courseId = (int)$data['course_id'];
        $lecturerId = (int)$data['lecturer_id'];
        $attendanceDate = $data['attendance_date']; // expected Y-m-d
        $status = $this->normalizeStatus($data['status']);

        // NOTE: your current DB schema uses the column name `date`.
        $stmt = $this->db->prepare(
            "SELECT id
             FROM attendance
             WHERE student_id = :student_id
               AND course_id = :course_id
               AND date = :attendance_date"
        );
        $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
            ':attendance_date' => $attendanceDate,
        ]);

        if ($stmt->fetch()) {
            $update = $this->db->prepare(
                "UPDATE attendance
                 SET status = :status,
                     lecturer_id = :lecturer_id
                 WHERE student_id = :student_id
                   AND course_id = :course_id
                   AND date = :attendance_date"
            );
            return $update->execute([
                ':status' => $status,
                ':lecturer_id' => $lecturerId,
                ':student_id' => $studentId,
                ':course_id' => $courseId,
                ':attendance_date' => $attendanceDate,
            ]);
        }

        $insert = $this->db->prepare(
            "INSERT INTO attendance (student_id, course_id, lecturer_id, date, status)
             VALUES (:student_id, :course_id, :lecturer_id, :attendance_date, :status)"
        );
        return $insert->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
            ':lecturer_id' => $lecturerId,
            ':attendance_date' => $attendanceDate,
            ':status' => $status,
        ]);
    }

    public function getAttendanceByCourse($courseId) {
        $stmt = $this->db->prepare(
            "SELECT a.*, s.reg_no, u.name as student_name
             FROM attendance a
             JOIN students s ON a.student_id = s.id
             JOIN users u ON s.user_id = u.id
             WHERE a.course_id = :course_id
             ORDER BY a.date DESC"
        );
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }

    public function getAttendanceByStudent($studentId) {
        $stmt = $this->db->prepare(
            "SELECT a.*, c.code as course_code, c.name as course_name
             FROM attendance a
             JOIN courses c ON a.course_id = c.id
             WHERE a.student_id = :student_id
             ORDER BY a.date DESC"
        );
        $stmt->execute([':student_id' => (int)$studentId]);
        return $stmt->fetchAll();
    }

    public function getAttendanceByDate($date) {
        $stmt = $this->db->prepare(
            "SELECT a.*, s.reg_no, u.name as student_name, c.code as course_code
             FROM attendance a
             JOIN students s ON a.student_id = s.id
             JOIN users u ON s.user_id = u.id
             JOIN courses c ON a.course_id = c.id
             WHERE a.date = :attendance_date
             ORDER BY a.course_id, a.student_id"
        );
        $stmt->execute([':attendance_date' => $date]);
        return $stmt->fetchAll();
    }

    public function getAttendanceSummary($courseId = null) {
        $sql = "
            SELECT
                COUNT(DISTINCT a.student_id) as total_students,
                COUNT(*) as total_records,
                SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) as late_count,
                ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as overall_percentage
            FROM attendance a
        ";

        if ($courseId) {
            $sql .= " WHERE a.course_id = :course_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':course_id' => $courseId]);
            return $stmt->fetch();
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAttendanceReport($courseId) {
        $stmt = $this->db->prepare(
            "SELECT
                s.reg_no,
                u.name as student_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
             FROM attendance a
             JOIN students s ON a.student_id = s.id
             JOIN users u ON s.user_id = u.id
             WHERE a.course_id = :course_id
             GROUP BY s.id
             ORDER BY percentage DESC"
        );
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }

    public function getStudentAttendancePercentage($studentId, $courseId = null) {
        $sql = "
            SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late,
                ROUND((SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as percentage
            FROM attendance
            WHERE student_id = :student_id
        ";

        if ($courseId) {
            $sql .= " AND course_id = :course_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':student_id' => (int)$studentId, ':course_id' => (int)$courseId]);
            return $stmt->fetch();
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':student_id' => (int)$studentId]);
        return $stmt->fetch();
    }

    public function getWeeklyAttendance() {
        $weeklyData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('l', strtotime($date));

            $stmt = $this->db->prepare(
                "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent,
                    ROUND((SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as percentage
                 FROM attendance
                 WHERE date = :attendance_date"
            );
            $stmt->execute([':attendance_date' => $date]);
            $result = $stmt->fetch();

            $weeklyData[] = [
                'day' => substr($dayName, 0, 3),
                'full_day' => $dayName,
                'date' => $date,
                'percentage' => $result['percentage'] ?? 0,
                'present' => $result['present'] ?? 0,
                'late' => $result['late'] ?? 0,
                'absent' => $result['absent'] ?? 0,
                'total' => $result['total'] ?? 0,
            ];
        }

        return $weeklyData;
    }

    public function getMonthlyAttendance($year, $month) {
        $stmt = $this->db->prepare(
            "SELECT
                DATE(a.date) as date,
                COUNT(*) as total_records,
                SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2) as daily_percentage
             FROM attendance a
             WHERE YEAR(a.date) = :year AND MONTH(a.date) = :month
             GROUP BY DATE(a.date)
             ORDER BY a.date ASC"
        );
        $stmt->execute([':year' => (int)$year, ':month' => (int)$month]);
        return $stmt->fetchAll();
    }

    public function getLowAttendanceStudents($threshold = 75, $courseId = null) {
        $sql = "
            SELECT
                s.id as student_id,
                s.reg_no,
                u.name as student_name,
                COUNT(a.id) as total_classes,
                SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as percentage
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
        $params = [':threshold' => (int)$threshold];
        if ($courseId) {
            $params[':course_id'] = (int)$courseId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getCourseAttendanceStats() {
        $stmt = $this->db->prepare(
            "SELECT
                c.id,
                c.code,
                c.name,
                COUNT(DISTINCT a.student_id) as total_students,
                COUNT(a.id) as total_records,
                SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) as average_attendance
             FROM courses c
             LEFT JOIN attendance a ON c.id = a.course_id
             GROUP BY c.id
             ORDER BY average_attendance DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function deleteAttendance($id) {
        $stmt = $this->db->prepare("DELETE FROM attendance WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    public function getAttendanceCountByStatus($courseId, $status, $startDate = null, $endDate = null) {
        $status = $this->normalizeStatus($status);

        $sql = "SELECT COUNT(*) as count FROM attendance WHERE course_id = :course_id AND status = :status";
        $params = [':course_id' => (int)$courseId, ':status' => $status];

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

