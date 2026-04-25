<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Edit Student</h3>
            <p>Update student information</p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control-custom" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control-custom" value="<?php echo htmlspecialchars($student['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg_no" class="form-control-custom" value="<?php echo htmlspecialchars($student['reg_no']); ?>" required>
                <small class="text-muted">Changing this will also change the login username and password</small>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control-custom" value="<?php echo htmlspecialchars($student['phone']); ?>">
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department_id" id="department_id" class="form-control-custom" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo ($student['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Course (Optional)</label>
                <select name="course_id" id="course_id" class="form-control-custom">
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" data-dept="<?php echo $course['department_id']; ?>" <?php echo ($student['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['code'] . ' - ' . $course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-custom btn-primary-custom"><i class="fas fa-save"></i> Update Student</button>
            <a href="<?php echo BASE_URL; ?>admin/students" class="btn-custom btn-outline-custom">Cancel</a>
        </form>
    </div>
</div>

<script>
    // Filter courses based on selected department
    document.getElementById('department_id').addEventListener('change', function() {
        var deptId = this.value;
        var courseSelect = document.getElementById('course_id');
        var options = courseSelect.options;
        
        courseSelect.value = "";
        
        for (var i = 0; i < options.length; i++) {
            var option = options[i];
            if (option.value === "") continue;
            
            var optionDept = option.getAttribute('data-dept');
            if (deptId === "" || optionDept === deptId) {
                option.style.display = "";
                option.disabled = false;
            } else {
                option.style.display = "none";
                option.disabled = true;
            }
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>