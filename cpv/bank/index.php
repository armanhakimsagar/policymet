

<!DOCTYPE html>
<html>
<head>
    <title>PolicyMet Login</title>
    <style>
        body {
            background-color: #670a23;
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background-color: white;
            color: black;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            animation: slideIn 1s ease;
        }
        .login-box img {
            width: 150px;
            display: block;
            margin: 0 auto 20px;
        }
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        input[type=email], input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type=submit] {
            background-color: #670a23;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .error { color: red; }
    </style>
</head>
<body>
<div class="login-box">
    <img src="https://policymet.com/img/logo.png" alt="PolicyMet Logo">
    <form method="post" action="login.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
        <?php
        if (isset($_GET['error'])) {
            echo '<p class="error">Invalid login credentials</p>';
        }
        ?>
    </form>
</div>
</body>
</html>
