- [x] Fix Attendance.php: status casing (Present/Absent/Late) everywhere + replace date column with attendance_date everywhere.
- [x] Fix Attendance.php SQL corruption (if any remains) after column name updates.
- [x] Fix LecturerController.php: when reading existing attendance and saving, use attendance_date + lecturer_id keys/columns.
- [x] Fix lecturer/attendance.php view: radio values should be Present/Late/Absent and checked comparisons must match enum casing.
- [x] Verify uniqueness: ensure logic does not create duplicates (recordAttendance uses unique key + update path).
- [ ] Basic manual test: lecturer records attendance twice same day/course/student -> only one row updated; report shows correct percentages.


