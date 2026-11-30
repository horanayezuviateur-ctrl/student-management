<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

$counts = array('modules' => 0, 'lecturers' => 0, 'assignments' => 0);
foreach ($counts as $table => $value) {
    $result = mysqli_query($con, "SELECT COUNT(*) FROM $table");
    if ($result) {
        $row = mysqli_fetch_array($result);
        $counts[$table] = $row[0];
    }
}

include __DIR__ . '/../includes/header.php';
?>

<h1>HOD Dashboard</h1>
<?php show_flash(); ?>

<p>Welcome, <strong><?php echo e($_SESSION['username']); ?></strong>. Here you can assign modules to lecturers.</p>

<div class="dashboard-grid">
    <div class="stat"><strong><?php echo e($counts['modules']); ?></strong><span>Available modules</span></div>
    <div class="stat"><strong><?php echo e($counts['lecturers']); ?></strong><span>Registered lecturers</span></div>
    <div class="stat"><strong><?php echo e($counts['assignments']); ?></strong><span>Module assignments</span></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a class="btn" href="assign_module.php">Assign a Module</a>
    <a class="btn btn-secondary" href="view_assignments.php">View Assignments</a>
    <a class="btn btn-secondary" href="view_modules.php">View Modules</a>
    <a class="btn btn-secondary" href="view_lecturers.php">View Lecturers</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
