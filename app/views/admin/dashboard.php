<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Good Morning, <?php echo $_SESSION['user_name']; ?>!</h3>
            <p>Welcome back to your dashboard</p>
        </div>
        <div class="date">
            <i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y'); ?>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4><i class="fas fa-user-graduate"></i> Total Students</h4>
            <div class="number"><?php echo number_format($total_students); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-book"></i> Total Courses</h4>
            <div class="number"><?php echo number_format($total_courses); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-chalkboard-user"></i> Total Lecturers</h4>
            <div class="number"><?php echo number_format($total_lecturers); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-chart-line"></i> Overall Attendance</h4>
            <div class="number"><?php echo $attendance_summary['overall_percentage'] ?? 0; ?>%</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-chart-pie"></i> Attendance Distribution</h3>
                </div>
                <canvas id="attendancePieChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-chart-line"></i> Weekly Attendance Trend</h3>
                </div>
                <canvas id="attendanceLineChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Today's Attendance Table -->
    <div class="card-custom">
        <div class="card-header-custom">
            <h3><i class="fas fa-clock"></i> Today's Attendance</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Present</th>
                        <th>Late</th>
                        <th>Absent</th>
                        <th>Total Records</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge-present"><?php echo $attendance_summary['present_count'] ?? 0; ?></span></td>
                        <td><span class="badge-late"><?php echo $attendance_summary['late_count'] ?? 0; ?></span></td>
                        <td><span class="badge-absent"><?php echo $attendance_summary['absent_count'] ?? 0; ?></span></td>
                        <td><?php echo $attendance_summary['total_records'] ?? 0; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card-custom">
        <div class="card-header-custom">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div class="quick-actions">
            <a href="<?php echo BASE_URL; ?>admin/add_student" class="btn-custom btn-primary-custom">
                <i class="fas fa-plus"></i> Add Student
            </a>
            <a href="<?php echo BASE_URL; ?>admin/add_course" class="btn-custom btn-primary-custom">
                <i class="fas fa-plus"></i> Add Course
            </a>
            <a href="<?php echo BASE_URL; ?>admin/add_lecturer" class="btn-custom btn-primary-custom">
                <i class="fas fa-plus"></i> Add Lecturer
            </a>
            <a href="<?php echo BASE_URL; ?>reports" class="btn-custom btn-outline-custom">
                <i class="fas fa-chart-line"></i> Generate Report
            </a>
        </div>
    </div>
</div>

<script>
// =====================================================
// PIE CHART - Attendance Distribution
// =====================================================
const pieCtx = document.getElementById('attendancePieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Present', 'Late', 'Absent'],
        datasets: [{
            data: [
                <?php echo $attendance_summary['present_count'] ?? 0; ?>,
                <?php echo $attendance_summary['late_count'] ?? 0; ?>,
                <?php echo $attendance_summary['absent_count'] ?? 0; ?>
            ],
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        size: 12
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.raw || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                        return `${label}: ${value} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// =====================================================
// LINE CHART - Weekly Attendance Trend
// =====================================================
const lineCtx = document.getElementById('attendanceLineChart').getContext('2d');

// Get weekly data from PHP
const weeklyLabels = <?php echo json_encode(array_column($weekly_attendance ?? [], 'day')); ?>;
const weeklyData = <?php echo json_encode(array_column($weekly_attendance ?? [], 'percentage')); ?>;

new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: weeklyLabels,
        datasets: [{
            label: 'Attendance Percentage',
            data: weeklyData,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#3b82f6',
            pointBorderColor: 'white',
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Attendance: ' + context.raw + '%';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                title: {
                    display: true,
                    text: 'Attendance Percentage (%)',
                    font: {
                        size: 12
                    }
                },
                grid: {
                    color: '#e2e8f0'
                },
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Day of Week',
                    font: {
                        size: 12
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

<style>
/* Additional styles for charts row */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -15px;
}

.col-md-6 {
    width: 50%;
    padding: 0 15px;
}

.mb-4 {
    margin-bottom: 25px;
}

@media (max-width: 768px) {
    .col-md-6 {
        width: 100%;
    }
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>