<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = null;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT s.*, u.username, u.password, u.profile_picture, u.id AS user_id
         FROM students s INNER JOIN users u ON u.id = s.user_id WHERE s.id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$message = '';
$message_type = 'success';

if (!$student) {
    $message = 'Student not found.';
    $message_type = 'error';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_number   = trim($_POST['registration_number'] ?? '');
    $full_name    = trim($_POST['full_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $gender       = $_POST['gender'] ?? '';
    $department   = trim($_POST['department'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $username     = trim($_POST['username'] ?? '');
    $password     = $_POST['password'] ?? '';

    if ($reg_number === '' || $full_name === '' || $email === '' || $phone === '' ||
        $department === '' || $academic_year === '' || $username === '') {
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
        mysqli_stmt_bind_param($stmt, 'si', $username, $student['user_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $username_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM students WHERE registration_number = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $reg_number, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $reg_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM students WHERE email = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $email, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $email_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($username_taken) {
            $message = 'That username is already in use.';
            $message_type = 'error';
        } elseif ($reg_taken) {
            $message = 'That registration number is already registered.';
            $message_type = 'error';
        } elseif ($email_taken) {
            $message = 'That email address is already registered.';
            $message_type = 'error';
        } else {
            $picture = handle_picture_upload(
                isset($_FILES['profile_picture']) ? $_FILES['profile_picture'] : null,
                'student',
                $student['profile_picture']
            );

            if (!$picture['ok']) {
                $message = $picture['error'];
                $message_type = 'error';
            } else {
                mysqli_begin_transaction($con);

                $new_hash = ($password === '') ? $student['password'] : password_hash($password, PASSWORD_DEFAULT);
                $user_id = (int)$student['user_id'];

                $stmt = mysqli_prepare($con, 'UPDATE users SET username = ?, password = ?, profile_picture = ? WHERE id = ?');
                mysqli_stmt_bind_param($stmt, 'sssi', $username, $new_hash, $picture['filename'], $user_id);
                $user_updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $stmt = mysqli_prepare(
                    $con,
                    'UPDATE students SET registration_number = ?, full_name = ?, email = ?, phone = ?,
                     gender = ?, department = ?, academic_year = ? WHERE id = ?'
                );
                mysqli_stmt_bind_param(
                    $stmt,
                    'sssssssi',
                    $reg_number, $full_name, $email, $phone, $gender, $department, $academic_year, $id
                );
                $student_updated = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($user_updated && $student_updated) {
                    mysqli_commit($con);
                    set_flash('success', 'Student details updated successfully.');
                    header('Location: view_students.php');
                    exit();
                }

                mysqli_rollback($con);
                $message = 'The student could not be updated: ' . mysqli_error($con);
                $message_type = 'error';
            }
        }
    }

    $student['registration_number'] = $reg_number;
    $student['full_name'] = $full_name;
    $student['email'] = $email;
    $student['phone'] = $phone;
    $student['gender'] = $gender;
    $student['department'] = $department;
    $student['academic_year'] = $academic_year;
    $student['username'] = $username;
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Edit Student</h1>

<?php if ($message !== '') { echo message_html($message, $message_type); } ?>

<?php if ($student) { ?>
<div class="card">
    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <div class="form-row">
            <div>
                <label for="registration_number">Registration Number *</label>
                <input type="text" id="registration_number" name="registration_number" value="<?php echo e($student['registration_number']); ?>" required>
            </div>
            <div>
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo e($student['full_name']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo e($student['email']); ?>" required>
            </div>
            <div>
                <label for="phone">Phone Number *</label>
                <input type="text" id="phone" name="phone" value="<?php echo e($student['phone']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                    <option value="Male"   <?php echo $student['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo $student['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other"  <?php echo $student['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            <div>
                <label for="department">Department *</label>
                <input type="text" id="department" name="department" value="<?php echo e($student['department']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="academic_year">Academic Year *</label>
                <input type="text" id="academic_year" name="academic_year" value="<?php echo e($student['academic_year']); ?>" required>
            </div>
            <div>
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo e($student['username']); ?>" required>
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
                <p class="hint">Current: <?php echo e($student['profile_picture']); ?></p>
            </div>
        </div>

        <button type="submit" class="btn">Update Student</button>
        <a class="btn btn-secondary" href="view_students.php">Cancel</a>
    </form>
</div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
