<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Record Attendance</h3>
            <p>Mark students as present, absent, or late</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label>Select Course</label>
                <select name="course_id" class="form-control-custom" onchange="this.form.submit()">
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo ($selected_course == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['code']); ?> - <?php echo htmlspecialchars($course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($selected_course): ?>
            <div class="col-md-3">
                <label>Select Date</label>
                <input type="date" name="date" value="<?php echo $selected_date; ?>" class="form-control-custom" onchange="this.form.submit()">
            </div>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($selected_course && !empty($students)): ?>
    <div class="card-custom">
        <h4>Course: <?php echo htmlspecialchars($selected_course); ?></h4>
        <p>Date: <?php echo $selected_date; ?></p>
        
        <form method="POST">
            <input type="hidden" name="course_id" value="<?php echo $selected_course; ?>">
            <input type="hidden" name="date" value="<?php echo $selected_date; ?>">
            
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Reg No</th>
                            <th>Student Name</th>
                            <th>Present</th>
                            <th>Late</th>
                            <th>Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                            <td>
                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="present" 
                                    <?php echo (isset($existing_attendance[$student['id']]) && $existing_attendance[$student['id']] == 'present') ? 'checked' : ''; ?>>
                            </td>
                            <td>
                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="late" 
                                    <?php echo (isset($existing_attendance[$student['id']]) && $existing_attendance[$student['id']] == 'late') ? 'checked' : ''; ?>>
                            </td>
                            <td>
                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="absent" 
                                    <?php echo (isset($existing_attendance[$student['id']]) && $existing_attendance[$student['id']] == 'absent') ? 'checked' : ''; ?>>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn-custom btn-primary-custom mt-3"><i class="fas fa-save"></i> Save Attendance</button>
        </form>
    </div>
    <?php elseif ($selected_course): ?>
    <div class="card-custom">
        <div class="alert alert-warning">No students enrolled in this course.</div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>