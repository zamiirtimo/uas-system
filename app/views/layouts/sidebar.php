<?php
$currentUrl = $_SERVER['REQUEST_URI'];
$role = $_SESSION['user_role'] ?? 'guest';
?>
<div class="sidebar">
    <div class="sidebar-logo">
        <h2><i class="fas fa-graduation-cap"></i> UAS</h2>
        <p>University Attendance System</p>
    </div>
    
    <div class="sidebar-menu">
        <?php if ($role === 'admin'): ?>
            <!-- Dashboard -->
            <a href="<?php echo BASE_URL; ?>admin/dashboard" class="menu-item <?php echo strpos($currentUrl, 'dashboard') !== false ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            
            <!-- Students Management -->
            <a href="<?php echo BASE_URL; ?>admin/students" class="menu-item <?php echo strpos($currentUrl, 'student') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i> <span>Students</span>
            </a>
            
            <!-- Courses Management -->
            <a href="<?php echo BASE_URL; ?>admin/courses" class="menu-item <?php echo strpos($currentUrl, 'course') !== false ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> <span>Courses</span>
            </a>
            
            <!-- Lecturers Management -->
            <a href="<?php echo BASE_URL; ?>admin/lecturers" class="menu-item <?php echo strpos($currentUrl, 'lecturer') !== false ? 'active' : ''; ?>">
                <i class="fas fa-chalkboard-user"></i> <span>Lecturers</span>
            </a>
            
            <!-- Reports -->
            <a href="<?php echo BASE_URL; ?>reports" class="menu-item <?php echo strpos($currentUrl, 'reports') !== false ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> <span>Reports</span>
            </a>
            
            <!-- Low Attendance Report (NEW) -->
            <a href="<?php echo BASE_URL; ?>admin/low_attendance" class="menu-item <?php echo strpos($currentUrl, 'low_attendance') !== false ? 'active' : ''; ?>">
                <i class="fas fa-exclamation-triangle"></i> <span>Low Attendance</span>
            </a>
            
            <!-- User Management (Admin only - can edit/delete all users) -->
            <a href="<?php echo BASE_URL; ?>admin/profile" class="menu-item <?php echo strpos($currentUrl, 'profile') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-cog"></i> <span>User Management</span>
            </a>
            
            <!-- Change Password (NEW) -->
            <a href="<?php echo BASE_URL; ?>admin/change_password" class="menu-item <?php echo strpos($currentUrl, 'change_password') !== false ? 'active' : ''; ?>">
                <i class="fas fa-key"></i> <span>Change Password</span>
            </a>
            
            <!-- System Settings (NEW) -->
            <a href="<?php echo BASE_URL; ?>admin/settings" class="menu-item <?php echo strpos($currentUrl, 'settings') !== false ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> <span>Settings</span>
            </a>
            
        <?php elseif ($role === 'lecturer'): ?>
            <!-- Lecturer Dashboard -->
            <a href="<?php echo BASE_URL; ?>lecturer/dashboard" class="menu-item <?php echo strpos($currentUrl, 'dashboard') !== false ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            
            <!-- Record Attendance -->
            <a href="<?php echo BASE_URL; ?>lecturer/attendance" class="menu-item <?php echo strpos($currentUrl, 'attendance') !== false ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i> <span>Record Attendance</span>
            </a>
            
            <!-- Reports -->
            <a href="<?php echo BASE_URL; ?>reports" class="menu-item <?php echo strpos($currentUrl, 'reports') !== false ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> <span>Reports</span>
            </a>
            
            <!-- Change Password for Lecturer (NEW) -->
            <a href="<?php echo BASE_URL; ?>admin/change_password" class="menu-item <?php echo strpos($currentUrl, 'change_password') !== false ? 'active' : ''; ?>">
                <i class="fas fa-key"></i> <span>Change Password</span>
            </a>
            
        <?php elseif ($role === 'student'): ?>
            <!-- Student Dashboard -->
            <a href="<?php echo BASE_URL; ?>student/dashboard" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            
            <!-- Change Password for Student (NEW) -->
            <a href="<?php echo BASE_URL; ?>admin/change_password" class="menu-item">
                <i class="fas fa-key"></i> <span>Change Password</span>
            </a>
            
        <?php endif; ?>
        
        <!-- Logout Button (visible to all roles) -->
        <a href="<?php echo BASE_URL; ?>logout" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>
</div>