<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$hods = mysqli_query($con, "SELECT id, username, profile_picture, created_at FROM users WHERE role = 'HOD' ORDER BY id DESC");

include __DIR__ . '/../includes/header.php';
?>

<h1>HOD Accounts</h1>
<?php show_flash(); ?>

<div class="card">
    <a class="btn" href="add_hod.php">Create HOD Account</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr><th>Picture</th><th>Username</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($hods) === 0) { ?>
            <tr><td colspan="4">No HOD accounts found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($hods)) { ?>
                <tr>
                    <td><img class="table-image" src="../uploads/<?php echo e($row['profile_picture']); ?>" alt="Picture"></td>
                    <td><?php echo e($row['username']); ?></td>
                    <td><?php echo e($row['created_at']); ?></td>
                    <td>
                        <a class="btn btn-small btn-secondary" href="edit_hod.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <form class="inline-form" method="POST" action="delete_hod.php"
                              onsubmit="return confirm('Are you sure you want to delete this HOD account?');">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                            <button type="submit" class="btn btn-small btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
