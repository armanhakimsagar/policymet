<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {
    $file_id = intval($_POST['file_id']);
    $employee_id = intval($_POST['employee_id']);

    if (!$file_id || !$employee_id) {
        header("Location: assign_file.php?msg=Invalid input");
        exit;
    }

    // Check if this file is already assigned
    $check = mysqli_query($conn, "SELECT id FROM assigned_files WHERE file_id = $file_id");

    if (mysqli_num_rows($check) > 0) {
        // Update existing assignment
        $update = mysqli_query($conn, "UPDATE assigned_files SET employee_id = $employee_id, assigned_at = NOW() WHERE file_id = $file_id");
    } else {
        // Insert new assignment
        $insert = mysqli_query($conn, "INSERT INTO assigned_files (file_id, employee_id, assigned_at) VALUES ($file_id, $employee_id, NOW())");
    }

    header("Location: assign_file.php?msg=Assignment+updated");
    exit;
} else {
    header("Location: assign_file.php?msg=Invalid+access");
    exit;
}
