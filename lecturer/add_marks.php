<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('lecturer'));

$lecturer_id = logged_in_record_id($con, $_SESSION['role']);

$assignment_id = isset($_REQUEST['assignment_id']) ? (int)$_REQUEST['assignment_id'] : 0;
$student_id = isset($_REQUEST['student_id']) ? (int)$_REQUEST['student_id'] : 0;
$assignment = null;
$student = null;
$mark = null;

if ($assignment_id > 0) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT a.id, a.module_id, a.academic_year, m.module_code, m.module_name
         FROM assignments a INNER JOIN modules m ON m.id = a.module_id
         WHERE a.id = ? AND a.lecturer_id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'ii', $assignment_id, $lecturer_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $assignment = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if ($assignment && $student_id > 0) {
    
    $stmt = mysqli_prepare($con, 'SELECT id, registration_number, full_name, academic_year FROM students WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$student || $student['academic_year'] !== $assignment['academic_year']) {
        $student = null;
    }
}

$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marks_input = trim($_POST['marks'] ?? '');

    if (!$assignment || !$student) {
        $message = 'You are not allowed to enter marks for this student and module.';
        $message_type = 'error';
    } elseif ($marks_input === '' || !is_numeric($marks_input)) {
        $message = 'Please enter a numeric mark.';
        $message_type = 'error';
    } elseif ((float)$marks_input < 0 || (float)$marks_input > 100) {
        $message = 'Marks must be between 0 and 100.';
        $message_type = 'error';
    } else {
        $marks_value = (float)$marks_input;
        $module_id = (int)$assignment['module_id'];
        $academic_year = $assignment['academic_year'];

        
        $stmt = mysqli_prepare(
            $con,
            'INSERT INTO marks (student_id, module_id, lecturer_id, marks, academic_year)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE marks = VALUES(marks), lecturer_id = VALUES(lecturer_id)'
        );
        mysqli_stmt_bind_param($stmt, 'iiids', $student_id, $module_id, $lecturer_id, $marks_value, $academic_year);
        $saved = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($saved) {
            set_flash('success', 'Marks saved successfully.');
            header('Location: view_students.php?assignment_id=' . $assignment_id);
            exit();
        }

        $message = 'The marks could not be saved: ' . mysqli_error($con);
        $message_type = 'error';
    }
}

if ($assignment && $student) {
    $stmt = mysqli_prepare(
        $con,
        'SELECT marks FROM marks WHERE student_id = ? AND module_id = ? AND academic_year = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'iis', $student_id, $assignment['module_id'], $assignment['academic_year']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $current_mark);
    $has_mark = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    $mark = $has_mark ? $current_mark : '';
}

include __DIR__ . '/../includes/header.php';
?>

<h1>Add / Update Marks</h1>

<?php if (!$assignment || !$student) { ?>
    <p class="message error">Invalid assignment or student. <a href="my_modules.php">Back to my modules</a></p>
<?php } else { ?>
    <?php echo message_html($message, $message_type); ?>

    <div class="card">
        <p><strong>Module:</strong> <?php echo e($assignment['module_code'] . ' - ' . $assignment['module_name']); ?><br>
           <strong>Student:</strong> <?php echo e($student['registration_number'] . ' - ' . $student['full_name']); ?><br>
           <strong>Academic Year:</strong> <?php echo e($assignment['academic_year']); ?></p>

        <form method="POST" action="" class="form">
            <input type="hidden" name="assignment_id" value="<?php echo (int)$assignment_id; ?>">
            <input type="hidden" name="student_id" value="<?php echo (int)$student_id; ?>">

            <label for="marks">Marks (0 - 100) *</label>
            <input type="number" id="marks" name="marks" min="0" max="100" step="0.01"
                   value="<?php echo e($mark); ?>" required>

            <button type="submit" class="btn">Save Marks</button>
            <a class="btn btn-secondary" href="view_students.php?assignment_id=<?php echo (int)$assignment_id; ?>">Cancel</a>
        </form>
    </div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
