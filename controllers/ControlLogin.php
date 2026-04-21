<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST["email"];
    $pass = trim($_POST["pass"]);


    $_SESSION["data"] = [
        "email" => $email,
        "pass" => $pass

    ];

    if ($error = validate_login($email, $pass, $conn)) {
        set_message("error", $error, "index.php?page=login");
    }

    set_message("success", "User Login Successfully", "index.php?page=home");

} else {
    header("index.php?page=error");
    exit;
}








?>