<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .student-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 24px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
    }
    .student-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .student-stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    .student-stat-card:hover {
        transform: translateY(-5px);
    }
    .student-stat-number {
        font-size: 36px;
        font-weight: 700;
        color: #1e3c72;
    }
    
    /* Notification Bell Styles */
    .notification-bell {
        position: relative;
        display: inline-block;
    }
    .notification-bell .bell-icon {
        font-size: 24px;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .notification-bell .bell-icon:hover {
        transform: scale(1.1);
    }
    .notification-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        font-size: 12px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
</style>

<div class="main-content" style="margin-left: 0;">
    <div class="container py-4">
        <div class="student-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-graduation-cap me-2"></i> Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
                    <p class="mb-0">Student Dashboard</p>
                </div>
                <div class="d-flex align-items-center">
                    <!-- Notification Bell Icon -->
                    <div class="notification-bell me-3">
                        <a href="<?php echo BASE_URL; ?>student/notifications" class="bell-icon">
                            <i class="fas fa-bell"></i>
                        </a>
                        <?php if (isset($unreadCount) && $unreadCount > 0): ?>
                            <span class="notification-badge"><?php echo $unreadCount; ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Logout Button -->
                    <a href="<?php echo BASE_URL; ?>logout" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <div class="student-stats">
            <div class="student-stat-card">
                <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                <h4>My Attendance</h4>
                <div class="student-stat-number"><?php echo $percentage; ?>%</div>
            </div>
            <div class="student-stat-card">
                <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
                <h4>Days Present</h4>
                <div class="student-stat-number"><?php echo $present_days; ?></div>
            </div>
            <div class="student-stat-card">
                <i class="fas fa-calendar-alt fa-2x text-warning mb-2"></i>
                <h4>Total Classes</h4>
                <div class="student-stat-number"><?php echo $total_classes; ?></div>
            </div>
        </div>

        <div class="card-custom">
            <h3><i class="fas fa-clock me-2"></i> My Attendance Records</h3>
            <div class="table-responsive mt-3">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Course</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?php echo $record['date']; ?></td>
                            <td><?php echo htmlspecialchars($record['course_code'] . ' - ' . $record['course_name']); ?></td>
                            <td><?php echo date('h:i A', strtotime($record['recorded_at'] ?? '09:00:00')); ?></td>
                            <td>
                                <span class="badge-<?php echo $record['status']; ?>">
                                    <i class="fas fa-<?php echo $record['status'] == 'present' ? 'check-circle' : ($record['status'] == 'late' ? 'clock' : 'times-circle'); ?>"></i>
                                    <?php echo ucfirst($record['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($attendance_records)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color: #cbd5e1;"></i>
                                    No attendance records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Auto-refresh notification count every 30 seconds -->
<script>
    function refreshNotificationCount() {
        fetch('<?php echo BASE_URL; ?>student/unread_count')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.notification-badge');
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count;
                    } else {
                        const bell = document.querySelector('.notification-bell');
                        const newBadge = document.createElement('span');
                        newBadge.className = 'notification-badge';
                        newBadge.textContent = data.count;
                        bell.appendChild(newBadge);
                    }
                } else {
                    if (badge) {
                        badge.remove();
                    }
                }
            })
            .catch(error => console.log('Error fetching notifications:', error));
    }
    
    // Refresh every 30 seconds
    setInterval(refreshNotificationCount, 30000);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>