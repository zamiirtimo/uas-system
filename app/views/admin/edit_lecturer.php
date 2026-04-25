<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Edit Lecturer</h3>
            <p>Update lecturer information</p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control-custom" value="<?php echo htmlspecialchars($lecturer['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control-custom" value="<?php echo htmlspecialchars($lecturer['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Staff ID</label>
                <input type="text" name="staff_id" class="form-control-custom" value="<?php echo htmlspecialchars($lecturer['staff_id']); ?>" required>
                <small class="text-muted">Changing this will also change the login password</small>
            </div>
            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" class="form-control-custom" value="<?php echo htmlspecialchars($lecturer['department']); ?>">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control-custom" value="<?php echo htmlspecialchars($lecturer['phone']); ?>">
            </div>
            <button type="submit" class="btn-custom btn-primary-custom"><i class="fas fa-save"></i> Update Lecturer</button>
            <a href="<?php echo BASE_URL; ?>admin/lecturers" class="btn-custom btn-outline-custom">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>