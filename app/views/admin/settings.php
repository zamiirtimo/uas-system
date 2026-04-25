<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>System Settings</h3>
            <p>Configure system preferences and manage your application</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- ===================================================== -->
        <!-- PROFILE PICTURE / LOGO SETTINGS -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-image"></i> Profile Picture & Logo</h3>
                </div>
                <div class="text-center mb-4">
                    <?php 
                    $profilePic = isset($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'default-avatar.png';
                    $logoPath = file_exists(__DIR__ . '/../../../public/uploads/logo.png') ? BASE_URL . 'uploads/logo.png' : BASE_URL . 'assets/images/default-logo.png';
                    ?>
                    <div class="profile-preview">
                        <img src="<?php echo BASE_URL; ?>uploads/<?php echo $profilePic; ?>" alt="Profile Picture" class="profile-img" id="profilePreview" 
                             onerror="this.src='<?php echo BASE_URL; ?>assets/images/default-avatar.png'">
                        <div class="mt-2">
                            <span class="badge-present">Current Profile Picture</span>
                        </div>
                    </div>
                    <div class="logo-preview mt-3">
                        <img src="<?php echo $logoPath; ?>" alt="System Logo" class="logo-img" id="logoPreview" style="max-width: 150px;">
                        <div class="mt-2">
                            <span class="badge-present">System Logo</span>
                        </div>
                    </div>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/upload_profile_picture" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Upload Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control-custom" accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF. Max size: 2MB</small>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-upload"></i> Upload Profile Picture
                    </button>
                </form>
                <hr>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/upload_logo" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Upload System Logo</label>
                        <input type="file" name="logo" class="form-control-custom" accept="image/*" onchange="previewLogo(this)">
                        <small class="text-muted">Recommended size: 150x50 pixels. Format: PNG with transparent background</small>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-upload"></i> Upload Logo
                    </button>
                </form>
            </div>
        </div>

        <!-- ===================================================== -->
        <!-- GENERAL SETTINGS (WITH SOMALILAND TIMEZONE) -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-cog"></i> General Settings</h3>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/settings">
                    <div class="form-group">
                        <label>Application Name</label>
                        <input type="text" name="app_name" class="form-control-custom" value="<?php echo APP_NAME; ?>" required>
                        <small class="text-muted">This name appears on the login page and emails</small>
                    </div>
                    <div class="form-group">
                        <label>Time Zone</label>
                        <select name="timezone" class="form-control-custom">
                            <option value="Africa/Mogadishu" <?php echo (date_default_timezone_get() == 'Africa/Mogadishu') ? 'selected' : ''; ?>>Africa/Mogadishu (Mogadishu)</option>
                            <option value="Africa/Hargeisa" <?php echo (date_default_timezone_get() == 'Africa/Hargeisa') ? 'selected' : ''; ?>>Africa/Hargeisa (Hargeisa, Somaliland)</option>
                            <option value="Africa/Nairobi">Africa/Nairobi (Kenya)</option>
                            <option value="Africa/Addis_Ababa">Africa/Addis Ababa (Ethiopia)</option>
                            <option value="Africa/Djibouti">Africa/Djibouti (Djibouti)</option>
                            <option value="UTC">UTC (Universal Time)</option>
                        </select>
                        <small class="text-muted">Select your local time zone. Hargeisa time is same as East Africa Time (EAT)</small>
                    </div>
                    <div class="form-group">
                        <label>Date Format</label>
                        <select name="date_format" class="form-control-custom">
                            <option value="Y-m-d">YYYY-MM-DD (2024-01-15)</option>
                            <option value="d/m/Y">DD/MM/YYYY (15/01/2024)</option>
                            <option value="m/d/Y">MM/DD/YYYY (01/15/2024)</option>
                            <option value="F j, Y">Month DD, YYYY (January 15, 2024)</option>
                            <option value="j F Y">DD Month YYYY (15 January 2024)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Language</label>
                        <select name="language" class="form-control-custom">
                            <option value="en" selected>English</option>
                            <option value="so">Somali (Soomaali)</option>
                            <option value="ar">Arabic (العربية)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-save"></i> Save General Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ===================================================== -->
        <!-- ATTENDANCE SETTINGS -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-calendar-check"></i> Attendance Settings</h3>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/attendance_settings">
                    <div class="form-group">
                        <label>Low Attendance Threshold (%)</label>
                        <input type="number" name="low_attendance_threshold" class="form-control-custom" value="75" min="0" max="100">
                        <small class="text-muted">Students below this percentage will appear in low attendance report</small>
                    </div>
                    <div class="form-group">
                        <label>Critical Attendance Threshold (%)</label>
                        <input type="number" name="critical_threshold" class="form-control-custom" value="50" min="0" max="100">
                        <small class="text-muted">Students below this percentage will receive critical warnings</small>
                    </div>
                    <div class="form-group">
                        <label>Auto-send Warning Notifications</label>
                        <select name="auto_warning" class="form-control-custom">
                            <option value="0">Disabled</option>
                            <option value="1" selected>Enabled (Send automatic warnings)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Default Attendance Status</label>
                        <select name="default_status" class="form-control-custom">
                            <option value="present">Present (Default)</option>
                            <option value="absent">Absent</option>
                            <option value="late">Late</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-save"></i> Save Attendance Settings
                    </button>
                </form>
            </div>
        </div>

        <!-- ===================================================== -->
        <!-- EMAIL SETTINGS -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-envelope"></i> Email Settings</h3>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/email_settings">
                    <div class="form-group">
                        <label>SMTP Host</label>
                        <input type="text" name="smtp_host" class="form-control-custom" placeholder="smtp.gmail.com">
                        <small class="text-muted">Leave empty to use PHP mail() function</small>
                    </div>
                    <div class="form-group">
                        <label>SMTP Port</label>
                        <input type="number" name="smtp_port" class="form-control-custom" placeholder="587">
                    </div>
                    <div class="form-group">
                        <label>SMTP Username</label>
                        <input type="email" name="smtp_user" class="form-control-custom" placeholder="your-email@gmail.com">
                    </div>
                    <div class="form-group">
                        <label>SMTP Password</label>
                        <input type="password" name="smtp_pass" class="form-control-custom">
                    </div>
                    <div class="form-group">
                        <label>Sender Email</label>
                        <input type="email" name="sender_email" class="form-control-custom" value="noreply@uas.com">
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-save"></i> Save Email Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ===================================================== -->
        <!-- SECURITY SETTINGS -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-shield-alt"></i> Security Settings</h3>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/security_settings">
                    <div class="form-group">
                        <label>Session Timeout (minutes)</label>
                        <input type="number" name="session_timeout" class="form-control-custom" value="120" min="5" max="480">
                        <small class="text-muted">Auto logout after inactivity</small>
                    </div>
                    <div class="form-group">
                        <label>Password Minimum Length</label>
                        <input type="number" name="min_password_length" class="form-control-custom" value="4" min="4" max="20">
                    </div>
                    <div class="form-group">
                        <label>Enable Two-Factor Authentication</label>
                        <select name="two_factor" class="form-control-custom">
                            <option value="0">Disabled</option>
                            <option value="1">Enabled (For Admin only)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Login Attempts Before Lockout</label>
                        <input type="number" name="max_attempts" class="form-control-custom" value="5" min="3" max="10">
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-save"></i> Save Security Settings
                    </button>
                </form>
            </div>
        </div>

        <!-- ===================================================== -->
        <!-- SYSTEM INFORMATION -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-info-circle"></i> System Information</h3>
                </div>
                <table class="table-custom">
                    <tr><th>PHP Version</th><td><?php echo phpversion(); ?></td></tr>
                    <tr><th>MySQL Version</th><td><?php echo $this->db->getAttribute(PDO::ATTR_SERVER_VERSION); ?></td></tr>
                    <tr><th>Server Software</th><td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td></tr>
                    <tr><th>System Time</th><td><?php echo date('F j, Y H:i:s'); ?></td><td><span class="badge-present"><?php echo date_default_timezone_get(); ?></span>
                    </tr>
                    <tr><th>Operating System</th><td><?php echo php_uname('s') . ' ' . php_uname('r'); ?></td></tr>
                    <tr><th>Server Name</th><td><?php echo $_SERVER['SERVER_NAME'] ?? 'localhost'; ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ===================================================== -->
        <!-- USAGE STATISTICS -->
        <!-- ===================================================== -->
        <div class="col-md-12 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-chart-bar"></i> System Usage Statistics</h3>
                </div>
                <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
                    <div class="stat-card">
                        <h4><i class="fas fa-users"></i> Total Users</h4>
                        <div class="number">
                            <?php 
                            $userCount = $this->db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
                            echo $userCount;
                            ?>
                        </div>
                    </div>
                    <div class="stat-card">
                        <h4><i class="fas fa-user-graduate"></i> Students</h4>
                        <div class="number">
                            <?php 
                            $studentCount = $this->db->query("SELECT COUNT(*) as count FROM students")->fetch()['count'];
                            echo $studentCount;
                            ?>
                        </div>
                    </div>
                    <div class="stat-card">
                        <h4><i class="fas fa-chalkboard-user"></i> Lecturers</h4>
                        <div class="number">
                            <?php 
                            $lecturerCount = $this->db->query("SELECT COUNT(*) as count FROM lecturers")->fetch()['count'];
                            echo $lecturerCount;
                            ?>
                        </div>
                    </div>
                    <div class="stat-card">
                        <h4><i class="fas fa-book"></i> Courses</h4>
                        <div class="number">
                            <?php 
                            $courseCount = $this->db->query("SELECT COUNT(*) as count FROM courses")->fetch()['count'];
                            echo $courseCount;
                            ?>
                        </div>
                    </div>
                    <div class="stat-card">
                        <h4><i class="fas fa-calendar-check"></i> Attendance Records</h4>
                        <div class="number">
                            <?php 
                            $attendanceCount = $this->db->query("SELECT COUNT(*) as count FROM attendance")->fetch()['count'];
                            echo number_format($attendanceCount);
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ===================================================== -->
        <!-- DATABASE MANAGEMENT -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3><i class="fas fa-database"></i> Database Management</h3>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>admin/backup_database">
                    <button type="submit" class="btn-custom btn-primary-custom w-100 mb-2" onclick="return confirm('Download database backup?')">
                        <i class="fas fa-download"></i> Download Database Backup
                    </button>
                </form>
                <hr>
                <h4>Cache Management</h4>
                <button class="btn-custom btn-outline-custom w-100" onclick="clearCache()">
                    <i class="fas fa-trash"></i> Clear System Cache
                </button>
                <hr>
                <h4>System Logs</h4>
                <a href="<?php echo BASE_URL; ?>admin/view_logs" class="btn-custom btn-outline-custom w-100">
                    <i class="fas fa-list"></i> View System Logs
                </a>
            </div>
        </div>

        <!-- ===================================================== -->
        <!-- DANGER ZONE -->
        <!-- ===================================================== -->
        <div class="col-md-6 mb-4">
            <div class="card-custom" style="border: 1px solid #ef4444;">
                <div class="card-header-custom">
                    <h3><i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> Danger Zone</h3>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h4>Reset Attendance Data</h4>
                        <p>This will clear all attendance records but keep users and courses.</p>
                        <button class="btn-custom btn-danger-custom" onclick="resetAttendance()">
                            <i class="fas fa-trash"></i> Reset Attendance Data
                        </button>
                    </div>
                    <div class="col-md-6">
                        <h4>Full System Reset</h4>
                        <p>⚠️ This will delete ALL data! Use with extreme caution.</p>
                        <button class="btn-custom btn-danger-custom" onclick="fullReset()">
                            <i class="fas fa-radiation"></i> Full System Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview profile picture before upload
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Preview logo before upload
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function clearCache() {
        if (confirm('Clear system cache? This may temporarily slow down the system.')) {
            fetch('<?php echo BASE_URL; ?>admin/clear_cache')
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(error => {
                    alert('Error clearing cache: ' + error);
                });
        }
    }
    
    function resetAttendance() {
        if (confirm('Are you sure you want to reset ALL attendance records? This action cannot be undone.')) {
            if (confirm('LAST WARNING: This will delete all attendance data. Are you ABSOLUTELY sure?')) {
                fetch('<?php echo BASE_URL; ?>admin/reset_attendance', { method: 'POST' })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    });
            }
        }
    }
    
    function fullReset() {
        if (confirm('⚠️ DANGER ZONE ⚠️\n\nThis will delete ALL data including students, lecturers, courses, and attendance records.\n\nType "DELETE ALL" to confirm.')) {
            let confirmation = prompt('Type "DELETE ALL" to confirm full system reset:');
            if (confirmation === 'DELETE ALL') {
                fetch('<?php echo BASE_URL; ?>admin/full_reset', { method: 'POST' })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            window.location.href = '<?php echo BASE_URL; ?>login';
                        }
                    });
            } else {
                alert('Reset cancelled. You did not type "DELETE ALL".');
            }
        }
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                if (alert.parentNode) alert.remove();
            }, 500);
        });
    }, 5000);
</script>

<style>
    .stats-grid {
        display: grid;
        gap: 20px;
        margin-bottom: 0;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 4px solid #3b82f6;
    }
    .stat-card .number {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
    }
    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #3b82f6;
        padding: 3px;
        background: white;
    }
    .logo-img {
        max-height: 60px;
        object-fit: contain;
    }
    .profile-preview, .logo-preview {
        background: #f8fafc;
        padding: 15px;
        border-radius: 16px;
        display: inline-block;
        width: 100%;
    }
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -15px;
    }
    .col-md-6 {
        width: 50%;
        padding: 0 15px;
    }
    .col-md-12 {
        width: 100%;
        padding: 0 15px;
    }
    .mb-4 {
        margin-bottom: 25px;
    }
    .w-100 {
        width: 100%;
    }
    .mb-2 {
        margin-bottom: 10px;
    }
    hr {
        margin: 15px 0;
        border: none;
        border-top: 1px solid #e2e8f0;
    }
    .text-center {
        text-align: center;
    }
    .mt-2 {
        margin-top: 10px;
    }
    .mt-3 {
        margin-top: 15px;
    }
    @media (max-width: 768px) {
        .col-md-6 {
            width: 100%;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>