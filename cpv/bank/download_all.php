<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);

// Fetch file paths from the database
$query = "SELECT * FROM file_uploads WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("No data found.");
}

$row = mysqli_fetch_assoc($result);

// List of file fields to include in zip
$file_fields = [
    'customer_photo',
    'customer_holding_picture',
    'customer_driving_license',
    'customer_nid',
    'uploaded_file',
    'office_signboard',
    'customer_lat_long'
];

$zip = new ZipArchive();
$zip_filename = "uploaded_files_{$id}.zip";

$tmp_file = tempnam(sys_get_temp_dir(), 'zip');
$zip->open($tmp_file, ZipArchive::CREATE);

// Add existing files to zip
foreach ($file_fields as $field) {
    if (!empty($row[$field])) {
        $file_path = 'uploads/' . basename($row[$field]);
        if (file_exists($file_path)) {
            $zip->addFile($file_path, basename($file_path));
        }
    }
}

$zip->close();

// Force download
header('Content-Type: application/zip');
header("Content-Disposition: attachment; filename=\"$zip_filename\"");
header('Content-Length: ' . filesize($tmp_file));
readfile($tmp_file);

// Clean up
unlink($tmp_file);
exit;
?>
