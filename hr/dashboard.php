<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$lecturer_count = 0;
$result = mysqli_query($con, 'SELECT COUNT(*) FROM lecturers');
if ($result) {
    $row = mysqli_fetch_array($result);
    $lecturer_count = $row[0];
}

$assignment_count = 0;
$result = mysqli_query($con, 'SELECT COUNT(*) FROM assignments');
if ($result) {
    $row = mysqli_fetch_array($result);
    $assignment_count = $row[0];
}

$hod_count = 0;
$result = mysqli_query($con, "SELECT COUNT(*) FROM users WHERE role = 'HOD'");
if ($result) {
    $row = mysqli_fetch_array($result);
    $hod_count = $row[0];
}

include __DIR__ . '/../includes/header.php';
?>

<h1>HR Dashboard</h1>
<?php show_flash(); ?>

<p>Welcome, <strong><?php echo e($_SESSION['username']); ?></strong>. Here you can manage lecturers and HOD accounts.</p>

<div class="dashboard-grid">
    <div class="stat"><strong><?php echo e($lecturer_count); ?></strong><span>Registered lecturers</span></div>
    <div class="stat"><strong><?php echo e($hod_count); ?></strong><span>HOD accounts</span></div>
    <div class="stat"><strong><?php echo e($assignment_count); ?></strong><span>Module assignments</span></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a class="btn" href="add_lecturer.php">Add New Lecturer</a>
    <a class="btn btn-secondary" href="view_lecturers.php">View All Lecturers</a>
    <a class="btn" href="add_hod.php">Create HOD Account</a>
    <a class="btn btn-secondary" href="view_hods.php">View HOD Accounts</a>
    <a class="btn btn-secondary" href="../update_picture.php">Change Picture</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
