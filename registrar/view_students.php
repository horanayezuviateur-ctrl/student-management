<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

$students = mysqli_query(
    $con,
    'SELECT s.id, s.registration_number, s.full_name, s.email, s.phone, s.department,
            s.academic_year, u.username, u.profile_picture
     FROM students s INNER JOIN users u ON u.id = s.user_id
     ORDER BY s.id DESC'
);

include __DIR__ . '/../includes/header.php';
?>

<h1>All Students</h1>
<?php show_flash(); ?>

<div class="card">
    <a class="btn" href="add_student.php">Register New Student</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Picture</th>
                <th>Reg. Number</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Year</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($students) === 0) { ?>
            <tr><td colspan="9">No students found.</td></tr>
        <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                <tr>
                    <td><img class="table-image" src="../uploads/<?php echo e($row['profile_picture']); ?>" alt="Picture"></td>
                    <td><?php echo e($row['registration_number']); ?></td>
                    <td><?php echo e($row['full_name']); ?></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['phone']); ?></td>
                    <td><?php echo e($row['department']); ?></td>
                    <td><?php echo e($row['academic_year']); ?></td>
                    <td><?php echo e($row['username']); ?></td>
                    <td>
                        <a class="btn btn-small" href="view_student.php?id=<?php echo (int)$row['id']; ?>">View</a>
                        <a class="btn btn-small btn-secondary" href="edit_student.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <form class="inline-form" method="POST" action="delete_student.php"
                              onsubmit="return confirm('Are you sure you want to delete this student?');">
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
