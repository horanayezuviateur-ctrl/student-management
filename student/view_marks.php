<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('student'));

$student_id = logged_in_record_id($con, $_SESSION['role']);

$student = null;
if ($student_id > 0) {
    $stmt = mysqli_prepare($con, 'SELECT registration_number, full_name, academic_year FROM students WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$marks = null;
$summary = array('count' => 0, 'total' => 0, 'average' => 0);

if ($student_id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT m.module_code, m.module_name, mk.marks, mk.academic_year, l.full_name AS lecturer_name
         FROM marks mk
         INNER JOIN modules m ON m.id = mk.module_id
         INNER JOIN lecturers l ON l.id = mk.lecturer_id
         WHERE mk.student_id = ?
         ORDER BY m.module_code'
    );
    mysqli_stmt_bind_param($stmt, 'i', $student_id);
    mysqli_stmt_execute($stmt);
    $marks = mysqli_stmt_get_result($stmt);

    $stmt = mysqli_prepare($con, 'SELECT COUNT(*) AS counter, SUM(marks) AS total, AVG(marks) AS average FROM marks WHERE student_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $summary = array(
        'count' => (int)$row['counter'],
        'total' => $row['total'] === null ? 0 : $row['total'],
        'average' => $row['average'] === null ? 0 : $row['average']
    );
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<h1>My Marks</h1>
<?php show_flash(); ?>

<?php if (!$student) { ?>
    <p class="message error">Your student record was not found. Please contact the registrar.</p>
<?php } else { ?>

<p><strong><?php echo e($student['full_name']); ?></strong> (<?php echo e($student['registration_number']); ?>)
   | Academic year: <?php echo e($student['academic_year']); ?></p>
<p class="hint">You can only see your own marks.</p>

<div class="card">
    <h2>Module Marks</h2>
    <table>
        <thead>
            <tr><th>Module Code</th><th>Module Name</th><th>Lecturer</th><th>Marks</th><th>Academic Year</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($marks) === 0) { ?>
            <tr><td colspan="5">No marks have been entered for you yet.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($marks)) { ?>
                <tr>
                    <td><?php echo e($row['module_code']); ?></td>
                    <td><?php echo e($row['module_name']); ?></td>
                    <td><?php echo e($row['lecturer_name']); ?></td>
                    <td><?php echo e($row['marks']); ?></td>
                    <td><?php echo e($row['academic_year']); ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Overall Marks</h2>
    <div class="dashboard-grid">
        <div class="stat"><strong><?php echo e($summary['count']); ?></strong><span>Modules with marks</span></div>
        <div class="stat"><strong><?php echo e($summary['total']); ?></strong><span>Total marks</span></div>
        <div class="stat"><strong><?php echo number_format($summary['average'], 2); ?></strong><span>Average mark</span></div>
    </div>
</div>

<p><a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a></p>

<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
