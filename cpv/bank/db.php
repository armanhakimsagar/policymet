<?php
// db.php
$servername = "localhost";
$username = "policyme_users";
$password = "6B8z-PG=[XJRW]cp";
$dbname = "policyme_user";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
