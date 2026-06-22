<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<style>
    /* Premium card-based status selector */
    .status-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }

    .status-card-option {
        position: relative;
        cursor: pointer;
        border-radius: 14px;
        padding: 14px 12px;
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 1px 0 rgba(0,0,0,0.02);
        transition: transform .08s ease, box-shadow .12s ease, border-color .12s ease;
        user-select: none;
    }

    .status-card-option:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .status-card-option .icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        margin: 0 auto 8px;
    }

    .status-card-option .title {
        font-weight: 800;
        font-size: 18px;
        text-align: center;
        margin-bottom: 4px;
    }

    .status-card-option .subtitle {
        font-size: 12.5px;
        color: rgba(0,0,0,0.65);
        text-align: center;
        margin-bottom: 2px;
        line-height: 1.25;
    }

    .status-card-option .bottom-bar {
        height: 4px;
        border-radius: 999px;
        margin-top: 10px;
        background: transparent;
    }

    /* Hide native radio inputs */
    .status-radio {
        display: none;
    }

    /* Active/selected state */
    .status-radio:checked + .status-card-option {
        border-color: rgba(0,0,0,0.18);
        box-shadow: 0 10px 25px rgba(0,0,0,0.10);
        transform: translateY(-1px);
    }

    /* Theme variants */
    .variant-present .icon-badge { background: rgba(34,197,94,0.12); }
    .variant-present { border-bottom: 4px solid rgba(34,197,94,0.95); }
    .variant-present .bottom-bar { background: rgba(34,197,94,0.95); }

    .variant-absent .icon-badge { background: rgba(239,68,68,0.12); }
    .variant-absent { border-bottom: 4px solid rgba(239,68,68,0.95); }
    .variant-absent .bottom-bar { background: rgba(239,68,68,0.95); }

    .variant-late .icon-badge { background: rgba(245,158,11,0.14); }
    .variant-late { border-bottom: 4px solid rgba(245,158,11,0.95); }
    .variant-late .bottom-bar { background: rgba(245,158,11,0.95); }

    /* Responsive grid alignment of student rows */
    .student-status-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }

    @media (max-width: 992px) {
        .status-cards { grid-template-columns: 1fr; }
    }
</style>

<div class="main-content">
    <div class="top-bar">
        <div class="welcome">
            <h3>Record Attendance</h3>
            <p>Mark students as Present, Absent, or Late</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card-custom">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label>Select Course</label>
                <select name="course_id" class="form-control-custom" onchange="this.form.submit()">
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo ($selected_course == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['code']); ?> - <?php echo htmlspecialchars($course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($selected_course): ?>
                <div class="col-md-3">
                    <label>Select Date</label>
                    <input type="date" name="date" value="<?php echo $selected_date; ?>" class="form-control-custom" onchange="this.form.submit()">
                </div>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($selected_course && !empty($students)): ?>
        <div class="card-custom">
            <h4>Course: <?php echo htmlspecialchars($selected_course); ?></h4>
            <p>Date: <?php echo $selected_date; ?></p>

            <form method="POST">
                <input type="hidden" name="course_id" value="<?php echo $selected_course; ?>">
                <input type="hidden" name="date" value="<?php echo $selected_date; ?>">

                <div class="student-status-grid">
                    <?php foreach ($students as $student): ?>
                        <?php
                            $sid = (int)$student['id'];
                            $existing = $existing_attendance[$sid] ?? null;
                        ?>
                        <div class="p-3" style="border:1px solid rgba(0,0,0,0.08); border-radius:16px; background:#fff;">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div style="font-weight:800;">Reg No: <?php echo htmlspecialchars($student['reg_no']); ?></div>
                                    <div style="color:rgba(0,0,0,0.7);"><?php echo htmlspecialchars($student['student_name']); ?></div>
                                </div>
                            </div>

                            <div class="status-cards" style="margin-top:14px;">
                                <!-- Present -->
                                <input
                                    class="status-radio"
                                    id="st_present_<?php echo $sid; ?>"
                                    type="radio"
                                    name="attendance[<?php echo $sid; ?>]"
                                    value="Present"
                                    <?php echo ($existing === 'Present') ? 'checked' : ''; ?>
                                >
                                <label for="st_present_<?php echo $sid; ?>" class="status-card-option variant-present">
                                    <div class="icon-badge">
                                        <i class="fas fa-user-check" style="color:rgba(34,197,94,1);"></i>
                                    </div>
                                    <div class="title">Present</div>
                                    <div class="subtitle">Student is present in the class</div>
                                    <div class="bottom-bar"></div>
                                </label>

                                <!-- Late -->
                                <input
                                    class="status-radio"
                                    id="st_late_<?php echo $sid; ?>"
                                    type="radio"
                                    name="attendance[<?php echo $sid; ?>]"
                                    value="Late"
                                    <?php echo ($existing === 'Late') ? 'checked' : ''; ?>
                                >
                                <label for="st_late_<?php echo $sid; ?>" class="status-card-option variant-late">
                                    <div class="icon-badge">
                                        <i class="fas fa-user-clock" style="color:rgba(245,158,11,1);"></i>
                                    </div>
                                    <div class="title">Late</div>
                                    <div class="subtitle">Student arrived after the class started</div>
                                    <div class="bottom-bar"></div>
                                </label>

                                <!-- Absent -->
                                <input
                                    class="status-radio"
                                    id="st_absent_<?php echo $sid; ?>"
                                    type="radio"
                                    name="attendance[<?php echo $sid; ?>]"
                                    value="Absent"
                                    <?php echo ($existing === 'Absent') ? 'checked' : ''; ?>
                                >
                                <label for="st_absent_<?php echo $sid; ?>" class="status-card-option variant-absent">
                                    <div class="icon-badge">
                                        <i class="fas fa-user-xmark" style="color:rgba(239,68,68,1);"></i>
                                    </div>
                                    <div class="title">Absent</div>
                                    <div class="subtitle">Student was not present</div>
                                    <div class="bottom-bar"></div>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn-custom btn-primary-custom mt-3">
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </form>
        </div>

    <?php elseif ($selected_course): ?>
        <div class="card-custom">
            <div class="alert alert-warning">No students enrolled in this course.</div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

