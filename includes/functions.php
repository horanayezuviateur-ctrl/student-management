<?php

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_path()
{
    $folder = basename(dirname($_SERVER['SCRIPT_FILENAME']));
    $role_folders = array('hr', 'registrar', 'hod', 'lecturer', 'student');
    return in_array($folder, $role_folders, true) ? '../' : '';
}

function role_folder($role)
{
    $folders = array(
        'HR'        => 'hr',
        'registrar' => 'registrar',
        'HOD'       => 'hod',
        'lecturer'  => 'lecturer',
        'student'   => 'student'
    );
    return isset($folders[$role]) ? $folders[$role] : '';
}

function message_html($message, $type = 'success')
{
    if ($message === '' || $message === null) {
        return '';
    }
    return '<div class="message ' . e($type) . '">' . e($message) . '</div>';
}

function set_flash($type, $message)
{
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function show_flash()
{
    if (isset($_SESSION['flash_message'])) {
        echo message_html($_SESSION['flash_message'], $_SESSION['flash_type']);
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

function logged_in_name($con)
{
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];
    $name = $_SESSION['username'];

    if ($role === 'lecturer' || $role === 'student') {
        $table = ($role === 'lecturer') ? 'lecturers' : 'students';
        $stmt = mysqli_prepare($con, "SELECT full_name FROM $table WHERE user_id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $found_name);
        if (mysqli_stmt_fetch($stmt)) {
            $name = $found_name;
        }
        mysqli_stmt_close($stmt);
    }

    return $name;
}

function handle_picture_upload($file, $prefix, $current_picture = 'default.png')
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return array('ok' => true, 'filename' => $current_picture);
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return array('ok' => false, 'error' => 'The picture could not be uploaded. Please try again.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return array('ok' => false, 'error' => 'The picture must be 2 MB or smaller.');
    }

    $image = @getimagesize($file['tmp_name']);
    $allowed = array(
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif'
    );

    if (!$image || !isset($allowed[$image['mime']])) {
        return array('ok' => false, 'error' => 'Only JPG, PNG, WEBP and GIF images are allowed.');
    }

    
    $filename = $prefix . '_' . uniqid() . '.' . $allowed[$image['mime']];
    $destination = dirname(__DIR__) . '/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return array('ok' => false, 'error' => 'The uploaded file could not be saved.');
    }

    return array('ok' => true, 'filename' => $filename);
}
?>
