<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('registrar'));

$message = '';
$message_type = 'success';

$form = array(
    'registration_number' => '', 'full_name' => '', 'email' => '',
    'phone' => '', 'gender' => 'Male', 'department' => '',
    'academic_year' => '2025/2026', 'username' => ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    $password = $_POST['password'] ?? '';

    if ($form['registration_number'] === '' || $form['full_name'] === '' || $form['email'] === '' ||
        $form['phone'] === '' || $form['department'] === '' || $form['academic_year'] === '' ||
        $form['username'] === '' || $password === '') {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'The password must contain at least 8 characters.';
        $message_type = 'error';
    } elseif (!in_array($form['gender'], array('Male', 'Female', 'Other'), true)) {
        $message = 'Please choose a valid gender.';
        $message_type = 'error';
    } else {
        
        $stmt = mysqli_prepare($con, 'SELECT id FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $form['username']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $username_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM students WHERE registration_number = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $form['registration_number']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $reg_taken = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM students WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $form['email']);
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
                'default.png'
            );

            if (!$picture['ok']) {
                $message = $picture['error'];
                $message_type = 'error';
            } else {
                
                mysqli_begin_transaction($con);

                $hash = password_hash($password, PASSWORD_DEFAULT);
                $role = 'student';
                $stmt = mysqli_prepare($con, 'INSERT INTO users (username, password, role, profile_picture) VALUES (?, ?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'ssss', $form['username'], $hash, $role, $picture['filename']);
                $user_inserted = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($user_inserted) {
                    $user_id = mysqli_insert_id($con);
                    $stmt = mysqli_prepare(
                        $con,
                        'INSERT INTO students (user_id, registration_number, full_name, email, phone, gender, department, academic_year)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                    );
                    mysqli_stmt_bind_param(
                        $stmt,
                        'isssssss',
                        $user_id,
                        $form['registration_number'],
                        $form['full_name'],
                        $form['email'],
                        $form['phone'],
                        $form['gender'],
                        $form['department'],
                        $form['academic_year']
                    );
                    $student_inserted = mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                } else {
                    $student_inserted = false;
                }

                if ($user_inserted && $student_inserted) {
                    mysqli_commit($con);
                    set_flash('success', 'Student registered successfully.');
                    header('Location: view_students.php');
                    exit();
                }

                mysqli_rollback($con);
                $message = 'The student could not be saved: ' . mysqli_error($con);
                $message_type = 'error';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Register New Student</h1>
<?php echo message_html($message, $message_type); ?>

<div class="card">
    <form method="POST" action="" enctype="multipart/form-data" class="form">
        <div class="form-row">
            <div>
                <label for="registration_number">Registration Number *</label>
                <input type="text" id="registration_number" name="registration_number" value="<?php echo e($form['registration_number']); ?>" required>
            </div>
            <div>
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo e($form['full_name']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo e($form['email']); ?>" required>
            </div>
            <div>
                <label for="phone">Phone Number *</label>
                <input type="text" id="phone" name="phone" value="<?php echo e($form['phone']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                    <option value="Male"   <?php echo $form['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo $form['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other"  <?php echo $form['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            <div>
                <label for="department">Department *</label>
                <input type="text" id="department" name="department" value="<?php echo e($form['department']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="academic_year">Academic Year *</label>
                <input type="text" id="academic_year" name="academic_year" value="<?php echo e($form['academic_year']); ?>" placeholder="e.g. 2025/2026" required>
            </div>
            <div>
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo e($form['username']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="password">Password * (at least 8 characters)</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div>
                <label for="profile_picture">Profile Picture (optional)</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </div>
        </div>

        <button type="submit" class="btn">Register Student</button>
        <a class="btn btn-secondary" href="view_students.php">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
