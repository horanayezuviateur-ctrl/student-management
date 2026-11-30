<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = null;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT s.*, u.username, u.profile_picture, u.created_at
         FROM students s INNER JOIN users u ON u.id = s.user_id WHERE s.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Student Details</h1>

<?php if (!$student) { ?>
    <p class="message error">Student not found. <a href="view_students.php">Back to students</a></p>
<?php } else { ?>
    <div class="card">
        <img src="../uploads/<?php echo e($student['profile_picture']); ?>" width="120" height="120" alt="Profile picture">
        <h2><?php echo e($student['full_name']); ?></h2>
        <table>
            <tr><th>Student ID</th><td><?php echo e($student['id']); ?></td></tr>
            <tr><th>Registration Number</th><td><?php echo e($student['registration_number']); ?></td></tr>
            <tr><th>Username</th><td><?php echo e($student['username']); ?></td></tr>
            <tr><th>Email</th><td><?php echo e($student['email']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo e($student['phone']); ?></td></tr>
            <tr><th>Gender</th><td><?php echo e($student['gender']); ?></td></tr>
            <tr><th>Department</th><td><?php echo e($student['department']); ?></td></tr>
            <tr><th>Academic Year</th><td><?php echo e($student['academic_year']); ?></td></tr>
            <tr><th>Created</th><td><?php echo e($student['created_at']); ?></td></tr>
        </table>
    </div>

    <a class="btn" href="edit_student.php?id=<?php echo (int)$student['id']; ?>">Edit Student</a>
    <a class="btn btn-secondary" href="view_students.php">Back to List</a>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
