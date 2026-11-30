<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('student'));

$student_id = logged_in_record_id($con, $_SESSION['role']);

$student = null;
if ($student_id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT s.id, s.registration_number, s.full_name, s.email, s.phone, s.gender,
                s.department, s.academic_year, u.username, u.profile_picture
         FROM students s INNER JOIN users u ON u.id = s.user_id
         WHERE s.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$modules = null;
if ($student) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT DISTINCT m.module_code, m.module_name, m.credit, l.full_name AS lecturer_name
         FROM assignments a
         INNER JOIN modules m ON m.id = a.module_id
         INNER JOIN lecturers l ON l.id = a.lecturer_id
         WHERE a.academic_year = ?
         ORDER BY m.module_code'
    );
    mysqli_stmt_bind_param($stmt, 's', $student['academic_year']);
    mysqli_stmt_execute($stmt);
    $modules = mysqli_stmt_get_result($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Student Dashboard</h1>
<?php show_flash(); ?>

<?php if (!$student) { ?>
    <p class="message error">Your student record was not found. Please contact the registrar.</p>
<?php } else { ?>

<div class="card">
    <h2>My Personal Details</h2>
    <img src="../uploads/<?php echo e($student['profile_picture']); ?>" width="100" height="100" alt="Profile picture">
    <table>
        <tr><th>Registration Number</th><td><?php echo e($student['registration_number']); ?></td></tr>
        <tr><th>Full Name</th><td><?php echo e($student['full_name']); ?></td></tr>
        <tr><th>Email</th><td><?php echo e($student['email']); ?></td></tr>
        <tr><th>Phone</th><td><?php echo e($student['phone']); ?></td></tr>
        <tr><th>Gender</th><td><?php echo e($student['gender']); ?></td></tr>
        <tr><th>Department</th><td><?php echo e($student['department']); ?></td></tr>
        <tr><th>Academic Year</th><td><?php echo e($student['academic_year']); ?></td></tr>
        <tr><th>Username</th><td><?php echo e($student['username']); ?></td></tr>
    </table>
</div>

<div class="card">
    <h2>My Registered Modules</h2>
    <table>
        <thead>
            <tr><th>Module Code</th><th>Module Name</th><th>Credits</th><th>Lecturer</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($modules) === 0) { ?>
            <tr><td colspan="4">No modules registered for your academic year yet.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($modules)) { ?>
                <tr>
                    <td><?php echo e($row['module_code']); ?></td>
                    <td><?php echo e($row['module_name']); ?></td>
                    <td><?php echo e($row['credit']); ?></td>
                    <td><?php echo e($row['lecturer_name']); ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<p><a class="btn" href="view_marks.php">View My Marks</a>
   <a class="btn btn-secondary" href="../update_picture.php">Change Picture</a></p>

<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
