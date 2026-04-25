<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>User Profile Management</h3>
            <p>View and manage all system users</p>
        </div>
        <a href="javascript:history.back()" class="btn-custom btn-outline-custom">
            <i class="fas fa-arrow-left"></i> Go Back
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- All Users Table -->
    <div class="card-custom">
        <div class="card-header-custom">
            <h3><i class="fas fa-users"></i> All System Users</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <?php 
                    // Safely get values with null checks
                    $userId = $user['id'] ?? 0;
                    $userName = isset($user['name']) ? htmlspecialchars($user['name']) : (isset($user['full_name']) ? htmlspecialchars($user['full_name']) : 'Unknown');
                    $userEmail = isset($user['email']) ? htmlspecialchars($user['email']) : '';
                    $userRole = $user['role'] ?? 'student';
                    $userCreated = isset($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : date('M d, Y');
                    ?>
                    <tr>
                        <td><?php echo $userId; ?></td>
                        <td><?php echo $userName; ?></td>
                        <td><?php echo $userEmail; ?></td>
                        <td>
                            <span class="badge-<?php echo $userRole == 'admin' ? 'present' : ($userRole == 'lecturer' ? 'late' : 'absent'); ?>">
                                <?php echo ucfirst($userRole); ?>
                            </span>
                        </td>
                        <td><?php echo $userCreated; ?></td>
                        <td>
                            <button class="btn-custom btn-primary-custom btn-sm" onclick="showEditModal(<?php echo $userId; ?>, '<?php echo addslashes($userName); ?>', '<?php echo addslashes($userEmail); ?>', '<?php echo $userRole; ?>')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <?php if ($userRole != 'admin'): ?>
                                <button class="btn-custom btn-danger-custom btn-sm" onclick="confirmDelete(<?php echo $userId; ?>, '<?php echo addslashes($userName); ?>')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            <?php endif; ?>
                            <button class="btn-custom btn-outline-custom btn-sm" onclick="showResetModal(<?php echo $userId; ?>, '<?php echo addslashes($userName); ?>')">
                                <i class="fas fa-key"></i> Reset Password
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:24px; padding:30px; width:500px; max-width:90%;">
        <h3><i class="fas fa-user-edit"></i> Edit User</h3>
        <form method="POST" action="<?php echo BASE_URL; ?>admin/profile/update">
            <input type="hidden" name="user_id" id="edit_user_id">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="edit_name" class="form-control-custom" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit_email" class="form-control-custom" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" id="edit_role" class="form-control-custom" required>
                    <option value="admin">Admin</option>
                    <option value="lecturer">Lecturer</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn-custom btn-primary-custom">Save Changes</button>
                <button type="button" class="btn-custom btn-outline-custom" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Reset Password Modal -->
<div id="resetModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:24px; padding:30px; width:500px; max-width:90%;">
        <h3><i class="fas fa-key"></i> Reset Password</h3>
        <p id="resetUserName"></p>
        <form method="POST" action="<?php echo BASE_URL; ?>admin/profile/reset_password">
            <input type="hidden" name="user_id" id="reset_user_id">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control-custom" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control-custom" required>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn-custom btn-primary-custom">Reset Password</button>
                <button type="button" class="btn-custom btn-outline-custom" onclick="closeResetModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:24px; padding:30px; width:400px; max-width:90%; text-align:center;">
        <i class="fas fa-exclamation-triangle" style="font-size:48px; color:#ef4444; margin-bottom:15px;"></i>
        <h3>Delete User</h3>
        <p id="deleteUserName"></p>
        <p>Are you sure you want to delete this user? This action cannot be undone.</p>
        <form method="POST" action="<?php echo BASE_URL; ?>admin/profile/delete">
            <input type="hidden" name="user_id" id="delete_user_id">
            <div class="mt-3 d-flex gap-2 justify-content-center">
                <button type="submit" class="btn-custom btn-danger-custom">Yes, Delete</button>
                <button type="button" class="btn-custom btn-outline-custom" onclick="closeDeleteModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showEditModal(id, name, email, role) {
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        document.getElementById('editModal').style.display = 'flex';
    }
    
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    
    function showResetModal(id, name) {
        document.getElementById('reset_user_id').value = id;
        document.getElementById('resetUserName').innerHTML = 'User: <strong>' + name + '</strong>';
        document.getElementById('resetModal').style.display = 'flex';
    }
    
    function closeResetModal() {
        document.getElementById('resetModal').style.display = 'none';
    }
    
    function confirmDelete(id, name) {
        document.getElementById('delete_user_id').value = id;
        document.getElementById('deleteUserName').innerHTML = '<strong>' + name + '</strong>';
        document.getElementById('deleteModal').style.display = 'flex';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    
    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('editModal')) {
            closeEditModal();
        }
        if (event.target == document.getElementById('resetModal')) {
            closeResetModal();
        }
        if (event.target == document.getElementById('deleteModal')) {
            closeDeleteModal();
        }
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>