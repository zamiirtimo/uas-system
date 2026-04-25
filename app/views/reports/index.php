<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Attendance Reports</h3>
            <p>Generate and download attendance reports</p>
        </div>
        <a href="javascript:history.back()" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Go Back
        </a>
    </div>

    <div class="card-custom">
        <h3>Generate Report</h3>
        <form method="POST" action="<?php echo BASE_URL; ?>reports" id="reportForm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label>Select Course</label>
                    <select name="course_id" class="form-control-custom" required>
                        <option value="">-- Select Course --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo $course['id']; ?>" <?php echo (isset($selectedCourse['id']) && $selectedCourse['id'] == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['code'] . ' - ' . $course['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn-custom btn-primary-custom" id="generateBtn">
                        <i class="fas fa-chart-line"></i> Generate Report
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php if ($reportData && !empty($reportData)): ?>
    <div class="card-custom">
        <div class="card-header-custom">
            <h3>Attendance Report - <?php echo htmlspecialchars($selectedCourse['code']); ?>: <?php echo htmlspecialchars($selectedCourse['name']); ?></h3>
            <form method="POST" action="<?php echo BASE_URL; ?>reports/download" id="downloadForm">
                <input type="hidden" name="course_id" value="<?php echo $selectedCourse['id']; ?>">
                <button type="submit" class="btn-custom btn-primary-custom" id="downloadBtn">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Reg No</th>
                        <th>Student Name</th>
                        <th>Total Classes</th>
                        <th>Present</th>
                        <th>Late</th>
                        <th>Absent</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo $row['total_classes']; ?></td>
                        <td><?php echo $row['present_count']; ?></td>
                        <td><?php echo $row['late_count']; ?></td>
                        <td><?php echo $row['absent_count']; ?></td>
                        <td>
                            <?php echo $row['percentage']; ?>%
                            <div class="progress-bar mt-1">
                                <div class="progress-fill" style="width: <?php echo $row['percentage']; ?>%;"></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
// Make sure forms submit properly
document.getElementById('generateBtn')?.addEventListener('click', function(e) {
    document.getElementById('reportForm').submit();
});

document.getElementById('downloadBtn')?.addEventListener('click', function(e) {
    document.getElementById('downloadForm').submit();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>