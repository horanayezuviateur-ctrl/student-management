<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hod = null;

if ($id > 0) {
    $stmt = mysqli_prepare($con, "SELECT id, username, profile_picture FROM users WHERE id = ? AND role = 'HOD' LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $hod = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$message = '';
$message_type = 'success';

if (!$hod) {
    $message = 'HOD account not found.';
    $message_type = 'error';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $message = 'Please enter a username.';
        $message_type = 'error';
    } elseif ($password !== '' && strlen($password) < 8) {
        $message = 'The new password must contain at least 8 characters.';
        $message_type = 'error';
    } else {
        $stmt = mysqli_prepare($con, 'SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $username, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $username_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($username_taken) {
            $message = 'That username is already in use.';
            $message_type = 'error';
        } else {
            $picture = handle_picture_upload(
                isset($_FILES['profile_picture']) ? $_FILES['profile_picture'] : null,
                'hod',
                $hod['profile_picture']
            );

            if (!$picture['ok']) {
                $message = $picture['error'];
                $message_type = 'error';
            } else {
                
                $stmt = mysqli_prepare($con, 'SELECT password FROM users WHERE id = ? LIMIT 1');
                mysqli_stmt_bind_param($stmt, 'i', $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $old_hash);
                mysqli_stmt_fetch($stmt);
                mysqli_stmt_close($stmt);

                $new_hash = ($password === '') ? $old_hash : password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare($con, "UPDATE users SET username = ?, password = ?, profile_picture = ? WHERE id = ? AND role = 'HOD'");
                mysqli_stmt_bind_param($stmt, 'sssi', $username, $new_hash, $picture['filename'], $id);
                $updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($updated) {
                    set_flash('success', 'HOD account updated successfully.');
                    header('Location: view_hods.php');
                    exit();
                }

                $message = 'The HOD account could not be updated: ' . mysqli_error($con);
                $message_type = 'error';
            }
        }
    }

    $hod['username'] = $username;
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Edit HOD Account</h1>

<?php if ($message !== '') { echo message_html($message, $message_type); } ?>

<?php if ($hod) { ?>
<div class="card">
    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <label for="username">Username *</label>
        <input type="text" id="username" name="username" value="<?php echo e($hod['username']); ?>" required>

        <label for="password">New Password (leave blank to keep the current one)</label>
        <input type="password" id="password" name="password">

        <label for="profile_picture">New Profile Picture (optional)</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
        <p class="hint">Current: <?php echo e($hod['profile_picture']); ?></p>

        <button type="submit" class="btn">Update HOD Account</button>
        <a class="btn btn-secondary" href="view_hods.php">Cancel</a>
    </form>
</div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
