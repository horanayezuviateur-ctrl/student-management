<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$lecturers = mysqli_query(
    $con,
    'SELECT l.id, l.full_name, l.email, l.phone, l.gender, l.department, u.profile_picture, u.username
     FROM lecturers l INNER JOIN users u ON u.id = l.user_id
     ORDER BY l.id DESC'
);

include __DIR__ . '/../includes/header.php';
?>

<h1>All Lecturers</h1>
<?php show_flash(); ?>

<div class="card">
    <a class="btn" href="add_lecturer.php">Add New Lecturer</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Picture</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($lecturers) === 0) { ?>
            <tr><td colspan="8">No lecturers found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($lecturers)) { ?>
                <tr>
                    <td><img class="table-image" src="../uploads/<?php echo e($row['profile_picture']); ?>" alt="Picture"></td>
                    <td><?php echo e($row['full_name']); ?></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['phone']); ?></td>
                    <td><?php echo e($row['gender']); ?></td>
                    <td><?php echo e($row['department']); ?></td>
                    <td><?php echo e($row['username']); ?></td>
                    <td>
                        <a class="btn btn-small" href="view_lecturer.php?id=<?php echo (int)$row['id']; ?>">View</a>
                        <a class="btn btn-small btn-secondary" href="edit_lecturer.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <form class="inline-form" method="POST" action="delete_lecturer.php"
                              onsubmit="return confirm('Are you sure you want to delete this lecturer?');">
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
