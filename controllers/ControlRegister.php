<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = trim($_POST["pass"]);
    $conpass = trim($_POST["conpass"]);


    $_SESSION["data"] = [
        "name" => $name,
        "email" => $email,
        "pass" => $pass,
        "conpass" => $conpass

    ];

    if ($error = validate_register($name, $email, $pass, $conpass,$conn)) {
        set_message("error", $error, "index.php?page=register");
    }

    if($message=register($name, $email, $pass, $conn)){
        set_message("success", $message, "index.php?page=home");
    }
}
else{
    header("index.php?page=error");
    exit;
}















?>