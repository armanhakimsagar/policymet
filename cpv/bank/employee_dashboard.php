<?php
session_start();
include 'db.php';

if (!isset($_SESSION['employee_id'])) {
    header("Location: employee_login.php");
    exit;
}

$employee_id = $_SESSION['employee_id'];

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: employee_login.php");
    exit;
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_field'])) {
    $uploadField = $_POST['upload_field'];
    $recordId = (int)$_POST['record_id'];
    $file = $_FILES['file'];

    if ($file['error'] === 0) {
        $uploadDir = 'uploads/';
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $col = mysqli_real_escape_string($conn, $uploadField);
            $targetPathEscaped = mysqli_real_escape_string($conn, $targetPath);
            mysqli_query($conn, "UPDATE file_uploads SET `$col` = '$targetPathEscaped' WHERE id = $recordId");
        }
    }
}

// Fetch data
$query = "
    SELECT af.*, fu.*
    FROM assigned_files af
    JOIN file_uploads fu ON af.file_id = fu.id
    WHERE af.employee_id = '$employee_id'
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header, footer { background-color: #7a0045; color: white; padding: 15px; text-align: center; }
        header h2, footer p { margin: 0; }
        .container { padding: 20px; }
        table.dataTable td { white-space: nowrap; vertical-align: top; }
        .upload-form { display: inline-block; }
        .upload-btn { padding: 2px 6px; margin-top: 5px; }
        .green-row { background-color: #d4edda !important; }
        .top-bar { margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }
        .top-bar input { padding: 5px; margin-right: 10px; }
        .logout-btn {
            background-color: #cc0000;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<header>
    <h2>Employee Dashboard - <?= htmlspecialchars($_SESSION['employee_name']) ?></h2>
</header>

<div class="container">
    <div class="top-bar">
        <div>
            <input type="text" id="phoneFilter" placeholder="Filter by Phone">
            <input type="date" id="dateFilter">
        </div>
        <a href="?logout=1" class="logout-btn">Logout</a>
    </div>

    <table id="fileTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>file_path</th>
                <th>customer_photo</th>
                <th>customer_lat_long</th>
                <th>office_signboard</th>
                <th>uploaded_file</th>
                <th>customer_nid</th>
                <th>customer_driving_license</th>
                <th>customer_holding_picture</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)):
                $fileFields = [
                    'file_path', 'customer_photo', 'customer_lat_long',
                    'office_signboard', 'uploaded_file', 'customer_nid',
                    'customer_driving_license', 'customer_holding_picture'
                ];

                $allUploaded = true;
                foreach ($fileFields as $field) {
                    if (empty($row[$field]) || !file_exists($row[$field])) {
                        $allUploaded = false;
                        break;
                    }
                }
            ?>
            <tr class="<?= $allUploaded ? 'green-row' : '' ?>">
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <?php foreach ($fileFields as $field): ?>
                    <td>
                    <?php if (!empty($row[$field]) && file_exists($row[$field])): ?>
                        <a href="<?= $row[$field] ?>" target="_blank">View</a>
                    <?php else: ?>
                        <form class="upload-form" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="record_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="upload_field" value="<?= $field ?>">
                            <input type="file" name="file" required>
                            <button class="upload-btn" type="submit">Upload</button>
                        </form>
                    <?php endif; ?>
                    </td>
                <?php endforeach; ?>
                <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="12">No assigned files found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

    <footer style="background-color: #7a0045; color: white; padding: 20px; text-align: center; margin-top: 40px;">
        <p>PolicyMet Limited is a pioneering digital banking platform based in Bangladesh.</p>
        <p>House no-440 (2nd Floor Left Side), Road no-6, Avenue-6, Mirpur-DOHS, Dhaka-1216</p>
        <p>Email: info@policymet.com | WhatsApp: +880 17110 35845</p>
    </footer>

<script>
    $(document).ready(function () {
        const table = $('#fileTable').DataTable({
            scrollX: true
        });

        // Phone Filter
        $('#phoneFilter').on('keyup', function () {
            table.column(2).search(this.value).draw();
        });

        // Date Filter
        $('#dateFilter').on('change', function () {
            table.column(11).search(this.value).draw();
        });
    });
</script>

</body>
</html>
