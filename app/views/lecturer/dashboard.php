<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Welcome, <?php echo $_SESSION['user_name']; ?>!</h3>
            <p>Lecturer Dashboard</p>
        </div>
        <div class="date">
            <i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y'); ?>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4><i class="fas fa-book"></i> My Courses</h4>
            <div class="number"><?php echo count($courses); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-user-graduate"></i> Total Students</h4>
            <div class="number"><?php echo $total_students; ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-clock"></i> Today's Date</h4>
            <div class="number" style="font-size: 20px;"><?php echo date('M j, Y'); ?></div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-check-circle"></i> Status</h4>
            <div class="number">Active</div>
        </div>
    </div>

    <div class="card-custom">
        <div class="card-header-custom">
            <h3><i class="fas fa-book-open"></i> My Courses</h3>
        </div>
        <div class="quick-actions">
            <?php foreach ($courses as $course): ?>
                <a href="<?php echo BASE_URL; ?>lecturer/attendance?course_id=<?php echo $course['id']; ?>" class="btn-custom btn-primary-custom">
                    <i class="fas fa-chalkboard"></i> <?php echo htmlspecialchars($course['code']); ?> - <?php echo htmlspecialchars($course['name']); ?>
                </a>
            <?php endforeach; ?>
            <?php if (empty($courses)): ?>
                <p class="text-muted">No courses assigned yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>