<?php
session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/includes/functions.php';

$base = base_path();

if (isset($_SESSION['user_id'])) {
    header('Location: ' . role_folder($_SESSION['role']) . '/dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        
        $stmt = mysqli_prepare($con, 'SELECT id, username, password, role, profile_picture FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $user_id, $db_username, $hash, $role, $picture);
        $found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($found && password_verify($password, $hash)) {
            
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $db_username;
            $_SESSION['role'] = $role;
            $_SESSION['profile_picture'] = $picture;

            header('Location: ' . role_folder($role) . '/dashboard.php');
            exit();
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-box">
    <h1>Student Management System</h1>
    <p class="login-subtitle">Please log in to continue</p>

    <?php echo message_html($error, 'error'); ?>

    <form method="POST" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-block">Log in</button>
    </form>

    <p class="login-hint">Initial HR credentials are found in README.txt of the codes</p>
</div>

</body>
</html>
