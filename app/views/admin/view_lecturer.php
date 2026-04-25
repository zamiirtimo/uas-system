<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Lecturer Details</h3>
            <p>View lecturer information</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/lecturers" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Back to Lecturers
        </a>
    </div>

    <div class="card-custom">
        <table class="table-custom">
            <tr><th style="width:200px;">Staff ID</th><td><?php echo htmlspecialchars($lecturer['staff_id']); ?></td></tr>
            <tr><th>Full Name</th><td><?php echo htmlspecialchars($lecturer['name']); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($lecturer['email']); ?></td></tr>
            <tr><th>Department</th><td><?php echo htmlspecialchars($lecturer['department']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo htmlspecialchars($lecturer['phone']); ?></td></tr>
            <tr><th>Registered Date</th><td><?php echo date('F j, Y', strtotime($lecturer['created_at'])); ?></td></tr>
        </table>
        
        <div class="mt-4">
            <a href="<?php echo BASE_URL; ?>admin/edit_lecturer/<?php echo $lecturer['id']; ?>" class="btn-custom btn-warning-custom">
                <i class="fas fa-edit"></i> Edit Lecturer
            </a>
            <a href="<?php echo BASE_URL; ?>admin/delete_lecturer/<?php echo $lecturer['id']; ?>" class="btn-custom btn-danger-custom" onclick="return confirm('Delete this lecturer?')">
                <i class="fas fa-trash"></i> Delete Lecturer
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>