<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_students.php');
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT u.id AS user_id, u.profile_picture
         FROM students s INNER JOIN users u ON u.id = s.user_id
         WHERE s.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user_id, $picture);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($found) {
        mysqli_begin_transaction($con);

        
        $stmt = mysqli_prepare($con, 'DELETE FROM users WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        $deleted = mysqli_affected_rows($con) > 0;
        mysqli_stmt_close($stmt);

        if ($deleted) {
            mysqli_commit($con);
            if ($picture !== 'default.png' && $picture) {
                @unlink(dirname(__DIR__) . '/uploads/' . $picture);
            }
            set_flash('success', 'Student deleted successfully.');
        } else {
            mysqli_rollback($con);
            set_flash('error', 'The student could not be deleted.');
        }
    } else {
        set_flash('error', 'Student not found.');
    }
}

header('Location: view_students.php');
exit();
?>
