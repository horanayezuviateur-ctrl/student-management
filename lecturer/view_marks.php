<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('lecturer'));

$lecturer_id = logged_in_record_id($con, $_SESSION['role']);

$stmt = mysqli_prepare(
    $con,
    'SELECT mk.id, mk.marks, mk.academic_year, s.id AS student_id,
            s.registration_number, s.full_name AS student_name,
            m.module_code, m.module_name,
            a.id AS assignment_id
     FROM marks mk
     INNER JOIN students s ON s.id = mk.student_id
     INNER JOIN modules m ON m.id = mk.module_id
     LEFT JOIN assignments a ON a.lecturer_id = mk.lecturer_id
                            AND a.module_id = mk.module_id
                            AND a.academic_year = mk.academic_year
     WHERE mk.lecturer_id = ?
     ORDER BY mk.id DESC'
);
mysqli_stmt_bind_param($stmt, 'i', $lecturer_id);
mysqli_stmt_execute($stmt);
$marks = mysqli_stmt_get_result($stmt);

include __DIR__ . '/../includes/header.php';
?>

<h1>Marks I Have Entered</h1>
<?php show_flash(); ?>

<div class="card">
    <table>
        <thead>
            <tr><th>Student</th><th>Registration No.</th><th>Module</th><th>Marks</th><th>Academic Year</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($marks) === 0) { ?>
            <tr><td colspan="6">No marks entered yet. <a href="my_modules.php">Open a module</a> to enter marks.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($marks)) { ?>
                <tr>
                    <td><?php echo e($row['student_name']); ?></td>
                    <td><?php echo e($row['registration_number']); ?></td>
                    <td><?php echo e($row['module_code'] . ' - ' . $row['module_name']); ?></td>
                    <td><?php echo e($row['marks']); ?></td>
                    <td><?php echo e($row['academic_year']); ?></td>
                    <td>
                        <?php if ($row['assignment_id']) { ?>
                            <a class="btn btn-small btn-secondary" href="add_marks.php?assignment_id=<?php echo (int)$row['assignment_id']; ?>&student_id=<?php echo (int)$row['student_id']; ?>">Edit</a>
                        <?php } else { ?>
                            <span class="hint">Assignment removed</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
