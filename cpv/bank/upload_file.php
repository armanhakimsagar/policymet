<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $id = (int)$_POST['id'];
    $field = $_POST['field'];

    $allowed_fields = ['file_path', 'customer_photo', 'customer_lat_long', 'office_signboard', 'uploaded_file', 'customer_nid', 'customer_driving_license', 'customer_holding_picture'];
    if (!in_array($field, $allowed_fields)) {
        die("Invalid field");
    }

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = time() . '_' . basename($_FILES['file']['name']);
    $filepath = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
        $query = "UPDATE file_uploads SET `$field` = '$filepath' WHERE id = $id";
        mysqli_query($conn, $query);
        header("Location: employee_dashboard.php");
        exit;
    } else {
        echo "File upload failed.";
    }
}
?>
