<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Low Attendance Report</h3>
            <p>Students with attendance below <?php echo $threshold; ?>%</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Warning Alert -->
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        <strong>Warning!</strong> Students with attendance below <?php echo $threshold; ?>% may not be eligible for final examinations.
    </div>

    <!-- Low Attendance Table -->
    <div class="card-custom">
        <div class="card-header-custom">
            <h3><i class="fas fa-exclamation-triangle"></i> Students at Risk</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Reg No</th>
                        <th>Student Name</th>
                        <th>Total Classes</th>
                        <th>Present</th>
                        <th>Attendance %</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                        <?php 
                        $percentage = $student['percentage'];
                        $statusClass = '';
                        $statusText = '';
                        if ($percentage < 50) {
                            $statusClass = 'badge-absent';
                            $statusText = 'Critical';
                        } elseif ($percentage < 65) {
                            $statusClass = 'badge-late';
                            $statusText = 'Warning';
                        } else {
                            $statusClass = 'badge-warning';
                            $statusText = 'At Risk';
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                            <td><?php echo $student['total_classes']; ?></td>
                            <td><?php echo $student['present_count']; ?></td>
                            <td>
                                <strong style="color: <?php echo $percentage < 50 ? '#ef4444' : ($percentage < 65 ? '#f59e0b' : '#eab308'); ?>;">
                                    <?php echo $percentage; ?>%
                                </strong>
                                <div class="progress-bar mt-1">
                                    <div class="progress-fill" style="width: <?php echo $percentage; ?>%; background: <?php echo $percentage < 50 ? '#ef4444' : ($percentage < 65 ? '#f59e0b' : '#eab308'); ?>;"></div>
                                </div>
                            </td>
                            <td><span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                            <td>
                                <button class="btn-custom btn-primary-custom btn-sm" onclick="sendWarning(<?php echo $student['student_id']; ?>, '<?php echo htmlspecialchars($student['student_name']); ?>', <?php echo $percentage; ?>)">
                                    <i class="fas fa-envelope"></i> Send Warning
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-check-circle fa-2x mb-2 d-block" style="color: #10b981;"></i>
                                Great! No students have attendance below <?php echo $threshold; ?>%.
                             </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="stats-grid" style="margin-top: 20px;">
        <div class="stat-card">
            <h4><i class="fas fa-users"></i> Total Students</h4>
            <div class="number"><?php echo count($students); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-chart-line"></i> Average Attendance</h4>
            <div class="number">
                <?php 
                $avg = 0;
                if (count($students) > 0) {
                    $sum = array_sum(array_column($students, 'percentage'));
                    $avg = round($sum / count($students), 1);
                }
                echo $avg; ?>%
            </div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-exclamation-triangle"></i> Critical (Below 50%)</h4>
            <div class="number">
                <?php 
                $critical = 0;
                foreach ($students as $s) {
                    if ($s['percentage'] < 50) $critical++;
                }
                echo $critical;
                ?>
            </div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-clock"></i> Warning (50-75%)</h4>
            <div class="number">
                <?php 
                $warning = 0;
                foreach ($students as $s) {
                    if ($s['percentage'] >= 50 && $s['percentage'] < 75) $warning++;
                }
                echo $warning;
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Send Warning Modal -->
<div id="warningModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:24px; padding:30px; width:500px; max-width:90%;">
        <h3><i class="fas fa-envelope"></i> Send Warning</h3>
        <p id="warningStudentName"></p>
        <p>Are you sure you want to send a warning notification to this student?</p>
        <form method="POST" action="<?php echo BASE_URL; ?>admin/send_warning">
            <input type="hidden" name="student_id" id="warningStudentId">
            <input type="hidden" name="percentage" id="warningPercentage">
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn-custom btn-primary-custom">Send Warning</button>
                <button type="button" class="btn-custom btn-outline-custom" onclick="closeWarningModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function sendWarning(id, name, percentage) {
        document.getElementById('warningStudentId').value = id;
        document.getElementById('warningStudentName').innerHTML = 'Student: <strong>' + name + '</strong><br>Attendance: <strong style="color:#ef4444;">' + percentage + '%</strong>';
        document.getElementById('warningPercentage').value = percentage;
        document.getElementById('warningModal').style.display = 'flex';
    }
    
    function closeWarningModal() {
        document.getElementById('warningModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('warningModal')) {
            closeWarningModal();
        }
    }
</script>

<style>
.badge-warning {
    background: linear-gradient(135deg, #eab308, #ca8a04);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>