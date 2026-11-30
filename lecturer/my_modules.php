<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('lecturer'));

$lecturer_id = logged_in_record_id($con, $_SESSION['role']);

$stmt = mysqli_prepare(
    $con,
    'SELECT a.id AS assignment_id, a.academic_year, m.module_code, m.module_name, m.credit
     FROM assignments a INNER JOIN modules m ON m.id = a.module_id
     WHERE a.lecturer_id = ? ORDER BY a.id DESC'
);
mysqli_stmt_bind_param($stmt, 'i', $lecturer_id);
mysqli_stmt_execute($stmt);
$assignments = mysqli_stmt_get_result($stmt);

include __DIR__ . '/../includes/header.php';
?>

<h1>My Assigned Modules</h1>
<?php show_flash(); ?>

<div class="card">
    <table>
        <thead>
            <tr><th>Module Code</th><th>Module Name</th><th>Credits</th><th>Academic Year</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($assignments) === 0) { ?>
            <tr><td colspan="5">No modules have been assigned to you yet.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($assignments)) { ?>
                <tr>
                    <td><?php echo e($row['module_code']); ?></td>
                    <td><?php echo e($row['module_name']); ?></td>
                    <td><?php echo e($row['credit']); ?></td>
                    <td><?php echo e($row['academic_year']); ?></td>
                    <td><a class="btn btn-small" href="view_students.php?assignment_id=<?php echo (int)$row['assignment_id']; ?>">View Students</a></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
