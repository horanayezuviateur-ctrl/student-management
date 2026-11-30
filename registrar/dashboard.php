<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

$student_count = 0;
$result = mysqli_query($con, 'SELECT COUNT(*) FROM students');
if ($result) {
    $row = mysqli_fetch_array($result);
    $student_count = $row[0];
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Registrar Dashboard</h1>
<?php show_flash(); ?>

<p>Welcome, <strong><?php echo e($_SESSION['username']); ?></strong>. Here you can manage all student registrations.</p>

<div class="dashboard-grid">
    <div class="stat"><strong><?php echo e($student_count); ?></strong><span>Registered students</span></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a class="btn" href="add_student.php">Register New Student</a>
    <a class="btn btn-secondary" href="view_students.php">View All Students</a>
    <a class="btn btn-secondary" href="../update_picture.php">Change Picture</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
