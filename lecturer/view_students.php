<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('lecturer'));

$lecturer_id = logged_in_record_id($con, $_SESSION['role']);
$assignment_id = isset($_GET['assignment_id']) ? (int)$_GET['assignment_id'] : 0;
$assignment = null;

if ($assignment_id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT a.id, a.module_id, a.academic_year, m.module_code, m.module_name
         FROM assignments a INNER JOIN modules m ON m.id = a.module_id
         WHERE a.id = ? AND a.lecturer_id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'ii', $assignment_id, $lecturer_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $assignment = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$students = null;
if ($assignment) {
    
    $stmt = mysqli_prepare(
        $con,
        'SELECT s.id, s.registration_number, s.full_name, mk.id AS mark_id, mk.marks
         FROM students s
         LEFT JOIN marks mk ON mk.student_id = s.id
                           AND mk.module_id = ?
                           AND mk.academic_year = ?
         WHERE s.academic_year = ?
         ORDER BY s.registration_number'
    );
    mysqli_stmt_bind_param($stmt, 'iss', $assignment['module_id'], $assignment['academic_year'], $assignment['academic_year']);
    mysqli_stmt_execute($stmt);
    $students = mysqli_stmt_get_result($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Students Registered for Module</h1>

<?php if (!$assignment) { ?>
    <p class="message error">This assignment does not exist or is not assigned to you. <a href="my_modules.php">Back to my modules</a></p>
<?php } else { ?>
    <p><strong><?php echo e($assignment['module_code'] . ' - ' . $assignment['module_name']); ?></strong>
       | Academic year: <?php echo e($assignment['academic_year']); ?></p>

    <div class="card">
        <table>
            <thead>
                <tr><th>Registration Number</th><th>Student Name</th><th>Marks</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($students) === 0) { ?>
                <tr><td colspan="4">No students registered for this academic year.</td></tr>
            <?php } else { ?>
                <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                    <tr>
                        <td><?php echo e($row['registration_number']); ?></td>
                        <td><?php echo e($row['full_name']); ?></td>
                        <td><?php echo $row['marks'] === null ? '<span class="hint">Not entered</span>' : e($row['marks']); ?></td>
                        <td><a class="btn btn-small" href="add_marks.php?assignment_id=<?php echo (int)$assignment['id']; ?>&student_id=<?php echo (int)$row['id']; ?>">
                            <?php echo $row['marks'] === null ? 'Add Marks' : 'Edit Marks'; ?>
                        </a></td>
                    </tr>
                <?php } ?>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<p><a class="btn btn-secondary" href="my_modules.php">Back to My Modules</a></p>

<?php include __DIR__ . '/../includes/footer.php'; ?>
