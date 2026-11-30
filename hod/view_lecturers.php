<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

$lecturers = mysqli_query(
    $con,
    'SELECT l.id, l.full_name, l.email, l.phone, l.department, u.profile_picture
     FROM lecturers l INNER JOIN users u ON u.id = l.user_id ORDER BY l.full_name'
);

include __DIR__ . '/../includes/header.php';
?>

<h1>Registered Lecturers</h1>
<?php show_flash(); ?>

<div class="card">
    <table>
        <thead>
            <tr><th>Picture</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Department</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($lecturers) === 0) { ?>
            <tr><td colspan="5">No lecturers found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($lecturers)) { ?>
                <tr>
                    <td><img class="table-image" src="../uploads/<?php echo e($row['profile_picture']); ?>" alt="Picture"></td>
                    <td><?php echo e($row['full_name']); ?></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['phone']); ?></td>
                    <td><?php echo e($row['department']); ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
