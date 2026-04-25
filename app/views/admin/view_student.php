<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Student Details</h3>
            <p>View student information</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/students" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Back to Students
        </a>
    </div>

    <div class="card-custom">
        <table class="table-custom">
            <tr><th style="width:200px;">Registration Number</th><td><?php echo htmlspecialchars($student['reg_no']); ?></td></tr>
            <tr><th>Full Name</th><td><?php echo htmlspecialchars($student['name']); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($student['email']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo htmlspecialchars($student['phone']); ?></td></tr>
            <tr><th>Department</th><td><?php echo htmlspecialchars($student['department_name'] ?? 'Not Assigned'); ?></td></tr>
            <tr><th>Course</th><td><?php echo htmlspecialchars($student['course_name'] ?? 'Not Assigned'); ?></td></tr>
            <tr><th>Registered Date</th><td><?php echo date('F j, Y', strtotime($student['registered_date'] ?? $student['joined_at'] ?? 'now')); ?></td></tr>
        </table>
        
        <div class="mt-4">
            <a href="<?php echo BASE_URL; ?>admin/edit_student/<?php echo $student['id']; ?>" class="btn-custom btn-warning-custom">
                <i class="fas fa-edit"></i> Edit Student
            </a>
            <a href="<?php echo BASE_URL; ?>admin/delete_student/<?php echo $student['id']; ?>" class="btn-custom btn-danger-custom" onclick="return confirm('Delete this student?')">
                <i class="fas fa-trash"></i> Delete Student
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>