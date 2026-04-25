<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Add New Student</h3>
            <p>Fill in the student information below</p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="POST" id="studentForm">
            <!-- Full Name -->
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control-custom" required placeholder="e.g., Khalid Hersi">
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control-custom" required placeholder="student@example.com">
            </div>
            
            <!-- Registration Number -->
            <div class="form-group">
                <label>Registration Number <span class="required">*</span></label>
                <input type="text" name="reg_no" class="form-control-custom" required placeholder="e.g., 2024/CS/001">
                <small class="text-muted">Password will be set to this registration number. Username will also be this number.</small>
            </div>
            
            <!-- Phone -->
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control-custom" placeholder="e.g., 0612345678">
            </div>
            
            <!-- Department (NEW) -->
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="department_id" id="department_id" class="form-control-custom" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>">
                            <?php echo htmlspecialchars($dept['name'] . ' (' . $dept['code'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Course (Filtered by Department) -->
            <div class="form-group">
                <label>Course (Optional)</label>
                <select name="course_id" id="course_id" class="form-control-custom">
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" data-dept="<?php echo $course['department_id']; ?>">
                            <?php echo htmlspecialchars($course['code'] . ' - ' . $course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Courses will be filtered based on selected department</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-custom btn-primary-custom">
                    <i class="fas fa-save"></i> Add Student
                </button>
                <a href="<?php echo BASE_URL; ?>admin/students" class="btn-custom btn-outline-custom">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .required {
        color: #ef4444;
        font-size: 14px;
    }
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
    }
    .text-muted {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    .alert-success {
        background: #dcfce7;
        color: #166534;
        border-left: 4px solid #10b981;
    }
    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }
</style>

<script>
    // Filter courses based on selected department
    document.getElementById('department_id').addEventListener('change', function() {
        var deptId = this.value;
        var courseSelect = document.getElementById('course_id');
        var options = courseSelect.options;
        
        // Reset course selection
        courseSelect.value = "";
        
        // Filter options
        for (var i = 0; i < options.length; i++) {
            var option = options[i];
            if (option.value === "") continue; // Skip the default option
            
            var optionDept = option.getAttribute('data-dept');
            
            if (deptId === "" || optionDept === deptId) {
                option.style.display = "";
                option.disabled = false;
            } else {
                option.style.display = "none";
                option.disabled = true;
            }
        }
    });
    
    // Form validation before submit
    document.getElementById('studentForm').addEventListener('submit', function(e) {
        var regNo = document.querySelector('input[name="reg_no"]').value;
        var email = document.querySelector('input[name="email"]').value;
        var name = document.querySelector('input[name="name"]').value;
        var department = document.getElementById('department_id').value;
        
        if (!name.trim()) {
            alert('Please enter student name');
            e.preventDefault();
            return false;
        }
        
        if (!email.trim()) {
            alert('Please enter email address');
            e.preventDefault();
            return false;
        }
        
        if (!regNo.trim()) {
            alert('Please enter registration number');
            e.preventDefault();
            return false;
        }
        
        if (!department) {
            alert('Please select a department');
            e.preventDefault();
            return false;
        }
        
        // Validate email format
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert('Please enter a valid email address');
            e.preventDefault();
            return false;
        }
        
        return true;
    });
    
    // Generate registration number suggestion based on department (optional)
    function generateRegNumber() {
        var deptSelect = document.getElementById('department_id');
        var selectedOption = deptSelect.options[deptSelect.selectedIndex];
        var deptCode = selectedOption.textContent.match(/\(([^)]+)\)/);
        
        if (deptCode && deptCode[1]) {
            var currentYear = new Date().getFullYear();
            var randomNum = Math.floor(Math.random() * 900) + 100;
            var suggestedRegNo = currentYear + '/' + deptCode[1] + '/' + randomNum;
            
            var regNoField = document.querySelector('input[name="reg_no"]');
            if (!regNoField.value) {
                regNoField.value = suggestedRegNo;
            }
        }
    }
    
    // Add suggestion on page load
    document.addEventListener('DOMContentLoaded', function() {
        var deptSelect = document.getElementById('department_id');
        if (deptSelect) {
            deptSelect.addEventListener('change', generateRegNumber);
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>