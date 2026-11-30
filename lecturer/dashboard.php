<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('lecturer'));

$lecturer_id = logged_in_record_id($con, $_SESSION['role']);

$module_count = 0;
$stmt = mysqli_prepare($con, 'SELECT COUNT(*) FROM assignments WHERE lecturer_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $lecturer_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $module_count);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$mark_count = 0;
$stmt = mysqli_prepare($con, 'SELECT COUNT(*) FROM marks WHERE lecturer_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $lecturer_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $mark_count);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

include __DIR__ . '/../includes/header.php';
?>

<h1>Lecturer Dashboard</h1>
<?php show_flash(); ?>

<p>Welcome, <strong><?php echo e(logged_in_name($con)); ?></strong>. You can only manage modules assigned to you.</p>

<div class="dashboard-grid">
    <div class="stat"><strong><?php echo e($module_count); ?></strong><span>Assigned modules</span></div>
    <div class="stat"><strong><?php echo e($mark_count); ?></strong><span>Marks entered</span></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a class="btn" href="my_modules.php">My Modules</a>
    <a class="btn btn-secondary" href="view_marks.php">View My Marks</a>
    <a class="btn btn-secondary" href="../update_picture.php">Change Picture</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
