<?php

require_once __DIR__ . '/includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handle_picture_upload(
        isset($_FILES['profile_picture']) ? $_FILES['profile_picture'] : null,
        'user_' . $_SESSION['user_id'],
        $_SESSION['profile_picture']
    );

    if (!$result['ok']) {
        $message = $result['error'];
        $message_type = 'error';
    } else {
        $stmt = mysqli_prepare($con, 'UPDATE users SET profile_picture = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $result['filename'], $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $_SESSION['profile_picture'] = $result['filename'];
        set_flash('success', 'Profile picture updated successfully.');
        header('Location: ' . $base . role_folder($_SESSION['role']) . '/dashboard.php');
        exit();
    }
}

include __DIR__ . '/includes/header.php';
?>

<h1>Change Profile Picture</h1>

<?php echo message_html($message, $message_type); ?>

<div class="card">
    <p>Current picture:</p>
    <img src="<?php echo $base; ?>uploads/<?php echo e($_SESSION['profile_picture']); ?>"
         width="100" height="100" alt="Current profile picture">

    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <label for="profile_picture">Choose a new picture (JPG, PNG, WEBP or GIF, max 2 MB)</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*" required>

        <button type="submit" class="btn">Update Picture</button>
        <a class="btn btn-secondary" href="<?php echo $base . role_folder($_SESSION['role']); ?>/dashboard.php">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
