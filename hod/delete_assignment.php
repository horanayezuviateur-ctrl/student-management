<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_assignments.php');
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $stmt = mysqli_prepare($con, 'DELETE FROM assignments WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_affected_rows($con) > 0;
    mysqli_stmt_close($stmt);

    set_flash($deleted ? 'success' : 'error', $deleted ? 'Assignment removed successfully.' : 'Assignment not found.');
}

header('Location: view_assignments.php');
exit();
?>
