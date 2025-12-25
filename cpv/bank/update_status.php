<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!in_array($status, ['Pending', 'Done', 'Cancel'])) {
        http_response_code(400);
        echo "Invalid status";
        exit;
    }

    $query = "UPDATE file_uploads SET status = '$status' WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        echo "OK";
    } else {
        http_response_code(500);
        echo "DB Error";
    }
}
?>
