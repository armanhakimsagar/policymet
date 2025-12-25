<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PolicyMet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #670a23;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header img {
            height: 40px;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {background-color: #f1f1f1;}
        .dropdown:hover .dropdown-content {display: block;}

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 40px;
        }
        .menu-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease;
        }
        .menu-card:hover {
            transform: scale(1.05);
        }
        .menu-card i {
            font-size: 30px;
            color: #670a23;
            margin-bottom: 10px;
        }
        .menu-card a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        .footer {
            background-color: #670a23;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://policymet.com/img/logo.png" alt="PolicyMet Logo">
        <div class="dropdown">
            <span><i class="fa fa-user"></i> Account ▾</span>
            <div class="dropdown-content">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="menu-container">
        <a href="employee.php">
            <div class="menu-card">
            <i class="fa fa-users"></i><br>
            Employee
        </div>
        </a>
        
        <a href="add_file.php">
        <div class="menu-card">
            <i class="fa fa-folder-plus"></i><br>
            Add File
        </div>
        </a>
        
        
        <a href="assign_file.php">
        <div class="menu-card">
            <i class="fa fa-folder-minus"></i><br>
            Assign File
        </div>
        </a>
        
        <a href="track_file.php">
        <div class="menu-card">
            <i class="fa fa-search"></i><br>
            Track File
        </div>
        </a>
        
        <a href="log.php">
        <div class="menu-card">
            <i class="fa fa-file-alt"></i><br>
            Log
        </div>
        </a>
        
        
    </div>

    <div class="footer">
        <p><strong>PolicyMet Limited</strong> is a pioneering digital banking platform based in Bangladesh.</p>
        <p>House no-440 (2nd Floor Left Side), Road no-6, Avenue-6, Mirpur-DOHS, Dhaka-1216</p>
        <p>Email: info@policymet.com | WhatsApp: +880 17110 35845</p>
    </div>
</body>
</html>