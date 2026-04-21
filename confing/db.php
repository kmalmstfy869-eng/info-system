<?php
$host = "localhost";
$db = "routing_system";
$user = "root";
$pass = "";
try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log(
        "[" . date("Y-m-d H:i:s") . "] " . $e->getMessage(),
        3,
        "confing/errors.log"
    );
    header("location:views/personal_website/mentainance.php");
    exit;
}




