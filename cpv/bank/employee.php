<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "policyme_users", "6B8z-PG=[XJRW]cp", "policyme_user");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$employees = $conn->query("SELECT * FROM employees");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title>Employee List</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #800000; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header img { height: 40px; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { display: none; position: absolute; background-color: #fff; min-width: 100px; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); z-index: 1; right: 0; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-content a { color: black; padding: 10px 15px; text-decoration: none; display: block; }
        .dropdown-content a:hover { background-color: #f1f1f1; }
        footer { background: #222; color: white; text-align: center; padding: 15px; font-size: 14px; position: fixed; bottom: 0; width: 100%; }
        .container { padding: 20px; }
        table { width: 100%; margin-top: 20px; background: white; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://policymet.com/img/logo.png" alt="PolicyMet Logo">
        <div class="dropdown">
            <span style="cursor:pointer;">👤 Admin ▾</span>
            <div class="dropdown-content">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            ← Back to Dashboard
        </a>
        <h2>Employee List</h2>
        <table id="employeeTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Covered Area</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($emp = $employees->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($emp['name']) ?></td>
                        <td><?= htmlspecialchars($emp['phone']) ?></td>
                        <td><?= htmlspecialchars($emp['address']) ?></td>
                        <td><?= htmlspecialchars($emp['covered_area']) ?></td>
                        <td><?= htmlspecialchars($emp['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer style="background-color: #7a0045; color: white; padding: 20px; text-align: center;">
        <p>PolicyMet Limited is a pioneering digital banking platform based in Bangladesh.</p>
        <p>House no-440 (2nd Floor Left Side), Road no-6, Avenue-6, Mirpur-DOHS, Dhaka-1216</p>
        <p>Email: info@policymet.com | WhatsApp: +880 17110 35845</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#employeeTable').DataTable();
        });
    </script>
</body>
</html>