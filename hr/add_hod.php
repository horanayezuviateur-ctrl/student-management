<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$message = '';
$message_type = 'success';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Please enter both a username and a password.';
        $message_type = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'The password must contain at least 8 characters.';
        $message_type = 'error';
    } else {
        
        $stmt = mysqli_prepare($con, 'SELECT id FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $username_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($username_taken) {
            $message = 'That username is already in use. Please choose another one.';
            $message_type = 'error';
        } else {
            $picture = handle_picture_upload(
                isset($_FILES['profile_picture']) ? $_FILES['profile_picture'] : null,
                'hod',
                'default.png'
            );

            if (!$picture['ok']) {
                $message = $picture['error'];
                $message_type = 'error';
            } else {
                
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $role = 'HOD';
                $stmt = mysqli_prepare($con, 'INSERT INTO users (username, password, role, profile_picture) VALUES (?, ?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $role, $picture['filename']);
                $saved = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($saved) {
                    set_flash('success', 'HOD account created successfully.');
                    header('Location: view_hods.php');
                    exit();
                }

                $message = 'The HOD account could not be created: ' . mysqli_error($con);
                $message_type = 'error';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Create HOD Account</h1>
<?php echo message_html($message, $message_type); ?>

<div class="card">
    <p class="hint">An HOD account has a username, a password and an optional profile picture. The username is shown as the name on the HOD dashboard.</p>

    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <label for="username">Username *</label>
        <input type="text" id="username" name="username" value="<?php echo e($username); ?>" required>

        <label for="password">Password * (at least 8 characters)</label>
        <input type="password" id="password" name="password" required>

        <label for="profile_picture">Profile Picture (optional)</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

        <button type="submit" class="btn">Create HOD Account</button>
        <a class="btn btn-secondary" href="view_hods.php">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
