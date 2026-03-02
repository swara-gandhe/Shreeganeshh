<?php
$host = "sql101.infinityfree.com";
$user = "if0_40647490";
$pass = "swara12october";
$db   = "if0_40647490_shreeganesh";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
