<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

$modules = mysqli_query($con, 'SELECT * FROM modules ORDER BY module_code');

include __DIR__ . '/../includes/header.php';
?>

<h1>Available Modules</h1>
<?php show_flash(); ?>

<div class="card">
    <table>
        <thead>
            <tr><th>Code</th><th>Module Name</th><th>Credits</th><th>Description</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($modules) === 0) { ?>
            <tr><td colspan="4">No modules found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($modules)) { ?>
                <tr>
                    <td><?php echo e($row['module_code']); ?></td>
                    <td><?php echo e($row['module_name']); ?></td>
                    <td><?php echo e($row['credit']); ?></td>
                    <td><?php echo e($row['module_description']); ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
