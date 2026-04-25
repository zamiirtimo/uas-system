<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Course Details</h3>
            <p>View course information</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/courses" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Back to Courses
        </a>
    </div>

    <div class="card-custom">
        <table class="table-custom">
            <tr><th style="width:200px;">Course Code</th><td><?php echo htmlspecialchars($course['code']); ?></td></tr>
            <tr><th>Course Name</th><td><?php echo htmlspecialchars($course['name']); ?></td></tr>
            <tr><th>Credit Hours</th><td><?php echo $course['credit_hours']; ?></td></tr>
            <tr><th>Department</th><td><?php echo htmlspecialchars($course['department_name'] ?? 'Not Assigned'); ?></td></tr>
            <tr><th>Lecturer</th><td><?php echo htmlspecialchars($course['lecturer_name'] ?? 'Not Assigned'); ?></td></tr>
            <tr><th>Staff ID</th><td><?php echo htmlspecialchars($course['staff_id'] ?? 'N/A'); ?></td></tr>
        </table>
        
        <div class="mt-4">
            <a href="<?php echo BASE_URL; ?>admin/edit_course/<?php echo $course['id']; ?>" class="btn-custom btn-warning-custom">
                <i class="fas fa-edit"></i> Edit Course
            </a>
            <a href="<?php echo BASE_URL; ?>admin/delete_course/<?php echo $course['id']; ?>" class="btn-custom btn-danger-custom" onclick="return confirm('Delete this course?')">
                <i class="fas fa-trash"></i> Delete Course
            </a>
        </div>
    </div>
</div>

<style>
    .table-custom th {
        background: #f8fafc;
        width: 200px;
    }
    .mt-4 {
        margin-top: 20px;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>