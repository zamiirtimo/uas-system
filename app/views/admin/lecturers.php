<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Lecturer Management</h3>
            <p>View, add, edit, or delete lecturers</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/add_lecturer" class="btn-custom btn-primary-custom">
            <i class="fas fa-plus"></i> Add Lecturer
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Search Form -->
    <div class="card-custom mb-4">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control-custom" 
                       placeholder="🔍 Search by name, email, staff ID or department..." 
                       value="<?php echo htmlspecialchars($search ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-custom btn-primary-custom w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>

    <?php if (!empty($search)): ?>
        <div class="alert alert-info">
            <i class="fas fa-filter"></i> Showing results for: <strong><?php echo htmlspecialchars($search); ?></strong>
            <a href="<?php echo BASE_URL; ?>admin/lecturers" class="float-end">Clear Search</a>
        </div>
    <?php endif; ?>

    <!-- Lecturers Table -->
    <div class="card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($lecturers) > 0): ?>
                        <?php foreach ($lecturers as $lecturer): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lecturer['staff_id']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['name']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['email']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['department']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['phone']); ?></td>
                            <td>
                                <!-- View Button -->
                                <a href="<?php echo BASE_URL; ?>admin/view_lecturer/<?php echo $lecturer['id']; ?>" class="btn-custom btn-info-custom btn-sm" title="View Lecturer">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Edit Button -->
                                <a href="<?php echo BASE_URL; ?>admin/edit_lecturer/<?php echo $lecturer['id']; ?>" class="btn-custom btn-warning-custom btn-sm" title="Edit Lecturer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Delete Button -->
                                <a href="<?php echo BASE_URL; ?>admin/delete_lecturer/<?php echo $lecturer['id']; ?>" class="btn-custom btn-danger-custom btn-sm" title="Delete Lecturer" onclick="return confirm('Are you sure you want to delete this lecturer?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color: #cbd5e1;"></i>
                                No lecturers found.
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
    .float-end {
        float: right;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>