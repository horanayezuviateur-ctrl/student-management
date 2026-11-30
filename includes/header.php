<?php

$role = $_SESSION['role'];
$picture = !empty($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : 'default.png';
$name = logged_in_name($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="<?php echo $base; ?>style.css">
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <h2 class="brand">Student<br>Management</h2>
        <p class="brand-sub">SMS Portal</p>

        <ul class="nav">
            <li><a href="<?php echo $base . role_folder($role); ?>/dashboard.php">Dashboard</a></li>

            <?php if ($role === 'HR') { ?>
                <li><a href="<?php echo $base; ?>hr/add_lecturer.php">Add Lecturer</a></li>
                <li><a href="<?php echo $base; ?>hr/view_lecturers.php">View Lecturers</a></li>
                <li><a href="<?php echo $base; ?>hr/add_hod.php">Create HOD Account</a></li>
                <li><a href="<?php echo $base; ?>hr/view_hods.php">View HOD Accounts</a></li>
            <?php } ?>

            <?php if ($role === 'registrar') { ?>
                <li><a href="<?php echo $base; ?>registrar/add_student.php">Add Student</a></li>
                <li><a href="<?php echo $base; ?>registrar/view_students.php">View Students</a></li>
            <?php } ?>

            <?php if ($role === 'HOD') { ?>
                <li><a href="<?php echo $base; ?>hod/view_modules.php">View Modules</a></li>
                <li><a href="<?php echo $base; ?>hod/view_lecturers.php">View Lecturers</a></li>
                <li><a href="<?php echo $base; ?>hod/assign_module.php">Assign Module</a></li>
                <li><a href="<?php echo $base; ?>hod/view_assignments.php">View Assignments</a></li>
            <?php } ?>

            <?php if ($role === 'lecturer') { ?>
                <li><a href="<?php echo $base; ?>lecturer/my_modules.php">My Modules</a></li>
                <li><a href="<?php echo $base; ?>lecturer/view_marks.php">View Marks</a></li>
            <?php } ?>

            <?php if ($role === 'student') { ?>
                <li><a href="<?php echo $base; ?>student/view_marks.php">My Marks</a></li>
            <?php } ?>

            <li><a href="<?php echo $base; ?>update_picture.php">Change Picture</a></li>
            <li><a href="<?php echo $base; ?>logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="user-box">
                <img src="<?php echo $base; ?>uploads/<?php echo e($picture); ?>" width="50" height="50" alt="Profile picture">
                <span>
                    <strong><?php echo e($name); ?></strong><br>
                    <small><?php echo e($role); ?></small>
                </span>
            </div>
            <a class="logout-link" href="<?php echo $base; ?>logout.php">Logout</a>
        </header>

        <main class="content">
