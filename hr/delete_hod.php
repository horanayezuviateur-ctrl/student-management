<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_hods.php');
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $stmt = mysqli_prepare($con, "SELECT profile_picture FROM users WHERE id = ? AND role = 'HOD' LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $picture);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($found) {
        $stmt = mysqli_prepare($con, "DELETE FROM users WHERE id = ? AND role = 'HOD'");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $deleted = mysqli_affected_rows($con) > 0;
        mysqli_stmt_close($stmt);

        if ($deleted) {
            if ($picture !== 'default.png' && $picture) {
                @unlink(dirname(__DIR__) . '/uploads/' . $picture);
            }
            set_flash('success', 'HOD account deleted successfully.');
        } else {
            set_flash('error', 'The HOD account could not be deleted.');
        }
    } else {
        set_flash('error', 'HOD account not found.');
    }
}

header('Location: view_hods.php');
exit();
?>
