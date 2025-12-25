<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PolicyMet - Add File</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .header {
            background: #800000;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header img { height: 40px; }
        .dropdown-content a:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://policymet.com/img/logo.png" alt="PolicyMet Logo">
        <div class="dropdown" style="position: relative;">
            <span style="cursor:pointer;">👤 Admin ▾</span>
            <div class="dropdown-content" style="display:none; position:absolute; right:0; background:#fff; box-shadow:0 8px 16px rgba(0,0,0,0.2); z-index:1;">
                <a href="logout.php" class="dropdown-item" style="padding:10px 15px; display:block; color:#000; text-decoration:none;">Logout</a>
            </div>
        </div>
    </div>

    <script>
        const dropdown = document.querySelector('.dropdown');
        const dropdownContent = dropdown.querySelector('.dropdown-content');
        dropdown.addEventListener('mouseenter', () => { dropdownContent.style.display = 'block'; });
        dropdown.addEventListener('mouseleave', () => { dropdownContent.style.display = 'none'; });
    </script>
    <div class="container mt-4">
