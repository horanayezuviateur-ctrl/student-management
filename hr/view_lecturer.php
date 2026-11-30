<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$lecturer = null;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT l.id, l.full_name, l.email, l.phone, l.gender, l.department, u.username, u.profile_picture, u.created_at
         FROM lecturers l INNER JOIN users u ON u.id = l.user_id WHERE l.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $lecturer = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Lecturer Details</h1>

<?php if (!$lecturer) { ?>
    <p class="message error">Lecturer not found. <a href="view_lecturers.php">Back to lecturers</a></p>
<?php } else { ?>
    <div class="card">
        <img src="../uploads/<?php echo e($lecturer['profile_picture']); ?>" width="120" height="120" alt="Profile picture">
        <h2><?php echo e($lecturer['full_name']); ?></h2>
        <table>
            <tr><th>Lecturer ID</th><td><?php echo e($lecturer['id']); ?></td></tr>
            <tr><th>Username</th><td><?php echo e($lecturer['username']); ?></td></tr>
            <tr><th>Email</th><td><?php echo e($lecturer['email']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo e($lecturer['phone']); ?></td></tr>
            <tr><th>Gender</th><td><?php echo e($lecturer['gender']); ?></td></tr>
            <tr><th>Department</th><td><?php echo e($lecturer['department']); ?></td></tr>
            <tr><th>Created</th><td><?php echo e($lecturer['created_at']); ?></td></tr>
        </table>
    </div>

    <a class="btn" href="edit_lecturer.php?id=<?php echo (int)$lecturer['id']; ?>">Edit Lecturer</a>
    <a class="btn btn-secondary" href="view_lecturers.php">Back to List</a>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
