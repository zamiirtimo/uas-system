<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Edit Course</h3>
            <p>Update course information</p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="POST">
            <div class="form-group">
                <label>Course Code</label>
                <input type="text" name="code" class="form-control-custom" value="<?php echo htmlspecialchars($course['code']); ?>" required>
            </div>
            <div class="form-group">
                <label>Course Name</label>
                <input type="text" name="name" class="form-control-custom" value="<?php echo htmlspecialchars($course['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Credit Hours</label>
                <input type="number" name="credit_hours" class="form-control-custom" value="<?php echo $course['credit_hours']; ?>" required>
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department_id" class="form-control-custom" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo ($course['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Lecturer</label>
                <select name="lecturer_id" class="form-control-custom">
                    <option value="">-- Select Lecturer --</option>
                    <?php foreach ($lecturers as $lecturer): ?>
                        <option value="<?php echo $lecturer['id']; ?>" <?php echo ($course['lecturer_id'] == $lecturer['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($lecturer['name'] . ' (' . $lecturer['staff_id'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-custom btn-primary-custom"><i class="fas fa-save"></i> Update Course</button>
            <a href="<?php echo BASE_URL; ?>admin/courses" class="btn-custom btn-outline-custom">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>