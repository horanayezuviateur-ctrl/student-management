<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HR'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$lecturer = null;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT l.*, u.username, u.password, u.profile_picture, u.id AS user_id
         FROM lecturers l INNER JOIN users u ON u.id = l.user_id WHERE l.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $lecturer = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$message = '';
$message_type = 'success';

if (!$lecturer) {
    $message = 'Lecturer not found.';
    $message_type = 'error';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $gender    = $_POST['gender'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';

    if ($full_name === '' || $email === '' || $phone === '' || $department === '' || $username === '') {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } elseif ($password !== '' && strlen($password) < 8) {
        $message = 'The new password must contain at least 8 characters.';
        $message_type = 'error';
    } elseif (!in_array($gender, array('Male', 'Female', 'Other'), true)) {
        $message = 'Please choose a valid gender.';
        $message_type = 'error';
    } else {
        
        $stmt = mysqli_prepare($con, 'SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $username, $lecturer['user_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $username_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM lecturers WHERE email = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $email, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $email_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($username_taken) {
            $message = 'That username is already in use.';
            $message_type = 'error';
        } elseif ($email_taken) {
            $message = 'That email address is already registered.';
            $message_type = 'error';
        } else {
            $picture = handle_picture_upload(
                isset($_FILES['profile_picture']) ? $_FILES['profile_picture'] : null,
                'lecturer',
                $lecturer['profile_picture']
            );

            if (!$picture['ok']) {
                $message = $picture['error'];
                $message_type = 'error';
            } else {
                
                mysqli_begin_transaction($con);

                
                $new_hash = ($password === '') ? $lecturer['password'] : password_hash($password, PASSWORD_DEFAULT);
                $user_id = (int)$lecturer['user_id'];

                $stmt = mysqli_prepare($con, 'UPDATE users SET username = ?, password = ?, profile_picture = ? WHERE id = ?');
                mysqli_stmt_bind_param($stmt, 'sssi', $username, $new_hash, $picture['filename'], $user_id);
                $user_updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $stmt = mysqli_prepare(
                    $con,
                    'UPDATE lecturers SET full_name = ?, email = ?, phone = ?, gender = ?, department = ? WHERE id = ?'
                );
                mysqli_stmt_bind_param($stmt, 'sssssi', $full_name, $email, $phone, $gender, $department, $id);
                $lecturer_updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($user_updated && $lecturer_updated) {
                    mysqli_commit($con);
                    set_flash('success', 'Lecturer details updated successfully.');
                    header('Location: view_lecturers.php');
                    exit();
                }

                mysqli_rollback($con);
                $message = 'The lecturer could not be updated: ' . mysqli_error($con);
                $message_type = 'error';
            }
        }
    }

    
    $lecturer['full_name'] = $full_name;
    $lecturer['email'] = $email;
    $lecturer['phone'] = $phone;
    $lecturer['gender'] = $gender;
    $lecturer['department'] = $department;
    $lecturer['username'] = $username;
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Edit Lecturer</h1>

<?php if ($message !== '') { echo message_html($message, $message_type); } ?>

<?php if ($lecturer) { ?>
<div class="card">
    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <div class="form-row">
            <div>
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo e($lecturer['full_name']); ?>" required>
            </div>
            <div>
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo e($lecturer['email']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="phone">Phone Number *</label>
                <input type="text" id="phone" name="phone" value="<?php echo e($lecturer['phone']); ?>" required>
            </div>
            <div>
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                    <option value="Male"   <?php echo $lecturer['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo $lecturer['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other"  <?php echo $lecturer['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="department">Department *</label>
                <input type="text" id="department" name="department" value="<?php echo e($lecturer['department']); ?>" required>
            </div>
            <div>
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo e($lecturer['username']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="password">New Password (leave blank to keep the current one)</label>
                <input type="password" id="password" name="password">
            </div>
            <div>
                <label for="profile_picture">New Profile Picture (optional)</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                <p class="hint">Current: <?php echo e($lecturer['profile_picture']); ?></p>
            </div>
        </div>

        <button type="submit" class="btn">Update Lecturer</button>
        <a class="btn btn-secondary" href="view_lecturers.php">Cancel</a>
    </form>
</div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
