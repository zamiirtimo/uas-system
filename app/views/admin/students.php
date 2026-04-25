<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Student Management</h3>
            <p>View, add, edit, or delete students</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/add_student" class="btn-custom btn-primary-custom">
            <i class="fas fa-plus"></i> Add Student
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
            <div class="col-md-5">
                <input type="text" name="search" class="form-control-custom" 
                       placeholder="🔍 Search by name, email, registration number or phone..." 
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
                <a href="<?php echo BASE_URL; ?>admin/students" class="btn-custom btn-outline-custom w-100">
                    <i class="fas fa-sync-alt"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <?php if (isset($totalRecords)): ?>
        <div class="mb-3">
            <small class="text-muted"><i class="fas fa-database"></i> Total records: <?php echo $totalRecords; ?></small>
        </div>
    <?php endif; ?>

    <!-- Students Table -->
    <div class="card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Reg No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['phone']); ?></td>
                            <td><?php echo htmlspecialchars($student['department_name'] ?? 'Not Assigned'); ?></td>
                            <td><?php echo htmlspecialchars($student['course_code'] ?? 'Not Assigned'); ?></td>
                            <td>
                                <!-- View Button -->
                                <a href="<?php echo BASE_URL; ?>admin/view_student/<?php echo $student['id']; ?>" class="btn-custom btn-info-custom btn-sm" title="View Student">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Edit Button -->
                                <a href="<?php echo BASE_URL; ?>admin/edit_student/<?php echo $student['id']; ?>" class="btn-custom btn-warning-custom btn-sm" title="Edit Student">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Delete Button -->
                                <a href="<?php echo BASE_URL; ?>admin/delete_student/<?php echo $student['id']; ?>" class="btn-custom btn-danger-custom btn-sm" title="Delete Student" onclick="return confirm('Are you sure you want to delete this student?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color: #cbd5e1;"></i>
                                No students found.
                                <?php if (!empty($search)): ?>
                                    <br>Try a different search term.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && !empty($pagination)): ?>
        <div class="mt-4">
            <?php echo $pagination; ?>
        </div>
    <?php endif; ?>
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