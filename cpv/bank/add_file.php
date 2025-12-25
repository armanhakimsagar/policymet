<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php'; // Make sure $conn is initialized here

$error = '';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');

    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $query = "INSERT INTO file_uploads (name, phone, file_path) VALUES ('$name', '$phone', '$target_file')";
            if (mysqli_query($conn, $query)) {
                header("Location: add_file.php?success=1");
                exit;
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        } else {
            $error = "Failed to upload file.";
        }
    } else {
        $error = "No file uploaded or file error.";
    }
}

include 'header.php';
?>

<h3>Add File</h3>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">File uploaded successfully.</div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <a href="track_file.php" class="btn btn-primary mb-3">← Track File</a>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3>Add File</h3>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">File uploaded successfully.</div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="add_file.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required>
                    <div class="invalid-feedback">Please enter your name.</div>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="phone" name="phone" required pattern="^01[3-9]\d{8}$" placeholder="e.g. 017XXXXXXXX">
                    <div class="invalid-feedback">Please enter a valid Bangladeshi phone number.</div>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">Attach File <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" id="file" name="file" required>
                    <div class="invalid-feedback">Please attach a file.</div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Upload</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
