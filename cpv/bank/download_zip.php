<?php
include 'db.php';

if (!isset($_GET['file_id'])) {
    exit('Invalid request.');
}

$file_id = intval($_GET['file_id']);

$sql = "SELECT * FROM file_uploads WHERE id = $file_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$files = [
    $row['customer_photo'],
    $row['customer_holding_picture'],
    $row['customer_driving_license'],
    $row['customer_nid'],
    $row['uploaded_file'],
    $row['office_signboard'],
    $row['customer_lat_long'],
    $row['file_path']
];

$zip = new ZipArchive();
$zipName = "files_{$file_id}.zip";

$tmpFile = tempnam('.', '');
$zip->open($tmpFile, ZipArchive::CREATE);

foreach ($files as $path) {
    if (!empty($path) && file_exists($path)) {
        $zip->addFile($path, basename($path));
    }
}

$zip->close();

header('Content-Type: application/zip');
header("Content-Disposition: attachment; filename=\"$zipName\"");
header('Content-Length: ' . filesize($tmpFile));
readfile($tmpFile);
unlink($tmpFile);
exit;
?>
