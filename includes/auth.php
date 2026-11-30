<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/connection.php';
require_once __DIR__ . '/functions.php';

$base = base_path();

function require_role($allowed_roles)
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . base_path() . 'login.php');
        exit();
    }

    if (!in_array($_SESSION['role'], $allowed_roles, true)) {
        
        header('Location: ' . base_path() . role_folder($_SESSION['role']) . '/dashboard.php');
        exit();
    }
}

function logged_in_record_id($con, $role)
{
    $table = ($role === 'lecturer') ? 'lecturers' : 'students';
    $user_id = $_SESSION['user_id'];
    $stmt = mysqli_prepare($con, "SELECT id FROM $table WHERE user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $record_id);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $found ? (int)$record_id : 0;
}
?>
