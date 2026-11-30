<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

$assignments = mysqli_query(
    $con,
    'SELECT a.id, a.academic_year, l.full_name AS lecturer_name,
            m.module_code, m.module_name
     FROM assignments a
     INNER JOIN lecturers l ON l.id = a.lecturer_id
     INNER JOIN modules m ON m.id = a.module_id
     ORDER BY a.id DESC'
);

include __DIR__ . '/../includes/header.php';
?>

<h1>Module Assignments</h1>
<?php show_flash(); ?>

<div class="card">
    <a class="btn" href="assign_module.php">Assign a Module</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr><th>Lecturer</th><th>Module Code</th><th>Module Name</th><th>Academic Year</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($assignments) === 0) { ?>
            <tr><td colspan="5">No assignments found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($assignments)) { ?>
                <tr>
                    <td><?php echo e($row['lecturer_name']); ?></td>
                    <td><?php echo e($row['module_code']); ?></td>
                    <td><?php echo e($row['module_name']); ?></td>
                    <td><?php echo e($row['academic_year']); ?></td>
                    <td>
                        <a class="btn btn-small btn-secondary" href="assign_module.php?edit=<?php echo (int)$row['id']; ?>">Edit</a>
                        <form class="inline-form" method="POST" action="delete_assignment.php"
                              onsubmit="return confirm('Remove this module assignment?');">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                            <button type="submit" class="btn btn-small btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
