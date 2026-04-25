<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Course Management</h3>
            <p>View, add, edit, or delete courses</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/add_course" class="btn-custom btn-primary-custom">
            <i class="fas fa-plus"></i> Add Course
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Search and Filter -->
    <div class="card-custom mb-4">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control-custom" 
                       placeholder="🔍 Search by code, name or lecturer..." 
                       value="<?php echo htmlspecialchars($search ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-control-custom">
                    <option value="">-- All Departments --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo (isset($department_id) && $department_id == $dept['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-custom btn-primary-custom w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo BASE_URL; ?>admin/courses" class="btn-custom btn-outline-custom w-100">
                    <i class="fas fa-sync-alt"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Courses Table -->
    <div class="card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Credit Hours</th>
                        <th>Department</th>
                        <th>Lecturer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($courses) > 0): ?>
                        <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['code']); ?></td>
                            <td><?php echo htmlspecialchars($course['name']); ?></td>
                            <td><?php echo htmlspecialchars($course['credit_hours']); ?></td>
                            <td><?php echo htmlspecialchars($course['department_name'] ?? 'Not Assigned'); ?></td>
                            <td><?php echo htmlspecialchars($course['lecturer_name'] ?? 'Not Assigned'); ?></td>
                            <td>
                                <!-- View Button -->
                                <a href="<?php echo BASE_URL; ?>admin/view_course/<?php echo $course['id']; ?>" class="btn-custom btn-info-custom btn-sm" title="View Course">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Edit Button -->
                                <a href="<?php echo BASE_URL; ?>admin/edit_course/<?php echo $course['id']; ?>" class="btn-custom btn-warning-custom btn-sm" title="Edit Course">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Delete Button -->
                                <a href="<?php echo BASE_URL; ?>admin/delete_course/<?php echo $course['id']; ?>" class="btn-custom btn-danger-custom btn-sm" title="Delete Course" onclick="return confirm('Are you sure you want to delete this course?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color: #cbd5e1;"></i>
                                No courses found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .btn-info-custom {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: white;
    }
    .btn-info-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(14,165,233,0.4);
    }
    .btn-warning-custom {
        background: linear-gradient(135deg, #eab308, #ca8a04);
        color: white;
    }
    .btn-warning-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(234,179,8,0.4);
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        margin: 0 2px;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>