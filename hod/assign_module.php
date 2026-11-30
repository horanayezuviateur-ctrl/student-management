<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(array('HOD'));

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$assignment = null;

if ($edit_id > 0) {
    $stmt = mysqli_prepare($con, 'SELECT id, lecturer_id, module_id, academic_year FROM assignments WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $assignment = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$assignment) {
        set_flash('error', 'Assignment not found.');
        header('Location: view_assignments.php');
        exit();
    }
}

$message = '';
$message_type = 'success';

$lecturer_id = $assignment ? (int)$assignment['lecturer_id'] : 0;
$module_id = $assignment ? (int)$assignment['module_id'] : 0;
$academic_year = $assignment ? $assignment['academic_year'] : '2025/2026';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lecturer_id = (int)($_POST['lecturer_id'] ?? 0);
    $module_id = (int)($_POST['module_id'] ?? 0);
    $academic_year = trim($_POST['academic_year'] ?? '');

    if ($lecturer_id <= 0 || $module_id <= 0 || $academic_year === '') {
        $message = 'Please select a lecturer, a module and enter the academic year.';
        $message_type = 'error';
    } else {
        
        $stmt = mysqli_prepare($con, 'SELECT id FROM lecturers WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $lecturer_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $lecturer_exists = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($con, 'SELECT id FROM modules WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $module_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found);
        $module_exists = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if (!$lecturer_exists || !$module_exists) {
            $message = 'The selected lecturer or module does not exist.';
            $message_type = 'error';
        } else {
            
            if ($edit_id > 0) {
                $stmt = mysqli_prepare(
                    $con,
                    'SELECT id FROM assignments WHERE lecturer_id = ? AND module_id = ? AND academic_year = ? AND id <> ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt, 'iiis', $lecturer_id, $module_id, $academic_year, $edit_id);
            } else {
                $stmt = mysqli_prepare(
                    $con,
                    'SELECT id FROM assignments WHERE lecturer_id = ? AND module_id = ? AND academic_year = ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt, 'iis', $lecturer_id, $module_id, $academic_year);
            }
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $found);
            $duplicate = mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if ($duplicate) {
                $message = 'This lecturer is already assigned to this module for that academic year.';
                $message_type = 'error';
            } elseif ($edit_id > 0) {
                $stmt = mysqli_prepare(
                    $con,
                    'UPDATE assignments SET lecturer_id = ?, module_id = ?, academic_year = ? WHERE id = ?'
                );
                mysqli_stmt_bind_param($stmt, 'iiis', $lecturer_id, $module_id, $academic_year, $edit_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                set_flash('success', 'Assignment updated successfully.');
                header('Location: view_assignments.php');
                exit();
            } else {
                $stmt = mysqli_prepare(
                    $con,
                    'INSERT INTO assignments (lecturer_id, module_id, academic_year) VALUES (?, ?, ?)'
                );
                mysqli_stmt_bind_param($stmt, 'iis', $lecturer_id, $module_id, $academic_year);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                set_flash('success', 'Module assigned to lecturer successfully.');
                header('Location: view_assignments.php');
                exit();
            }
        }
    }
}

$lecturers = mysqli_query($con, 'SELECT id, full_name FROM lecturers ORDER BY full_name');
$modules = mysqli_query($con, 'SELECT id, module_code, module_name FROM modules ORDER BY module_code');

include __DIR__ . '/../includes/header.php';
?>

<h1><?php echo $edit_id > 0 ? 'Edit Module Assignment' : 'Assign Module to Lecturer'; ?></h1>
<?php echo message_html($message, $message_type); ?>

<div class="card">
    <form method="POST" action="" class="form">

        <label for="lecturer_id">Lecturer *</label>
        <select id="lecturer_id" name="lecturer_id" required>
            <option value="">-- Select Lecturer --</option>
            <?php while ($row = mysqli_fetch_assoc($lecturers)) { ?>
                <option value="<?php echo (int)$row['id']; ?>"
                    <?php echo $lecturer_id === (int)$row['id'] ? 'selected' : ''; ?>>
                    <?php echo e($row['full_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label for="module_id">Module *</label>
        <select id="module_id" name="module_id" required>
            <option value="">-- Select Module --</option>
            <?php while ($row = mysqli_fetch_assoc($modules)) { ?>
                <option value="<?php echo (int)$row['id']; ?>"
                    <?php echo $module_id === (int)$row['id'] ? 'selected' : ''; ?>>
                    <?php echo e($row['module_code'] . ' - ' . $row['module_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label for="academic_year">Academic Year *</label>
        <input type="text" id="academic_year" name="academic_year" value="<?php echo e($academic_year); ?>" placeholder="e.g. 2025/2026" required>

        <button type="submit" class="btn"><?php echo $edit_id > 0 ? 'Update Assignment' : 'Assign Module'; ?></button>
        <a class="btn btn-secondary" href="view_assignments.php">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
