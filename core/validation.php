<?php

function validate_required($name, $value)
{
    if (empty($value)) {
        return "$name is required";
    }
}
function validate_email($email, $conn)
{

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email address";
    }
    $data = get_data_users($conn);
    foreach ($data as $key => $value) {
        if ($value["email"] == $email) {
            return "Email Already Exists";
        }
    }
    return false;
}

function validate_password($password)
{
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters long";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        return " Password must contain at least one uppercase letter";
    }
    if (!preg_match("/[a-z]/", $password)) {
        return " Password must contain at least one lowercase letter";
    }
    if (!preg_match("/[0-9]/", $password)) {
        return " Password must contain at least one number ";
    }

}

function validate_conf_pass($pass, $password_confirm)
{
    if ($pass !== $password_confirm) {
        return " passwords  do not match ";
    }
}

function validate_register($name, $email, $password, $password_confirm, $conn)
{

    $info = [
        "name" => $name,
        "email" => $email,
        "password" => $password,
        "password_confirm" => $password_confirm
    ];
    foreach ($info as $name => $value) {
        if ($error = validate_required($name, $value)) {
            return $error;
        }
    }

    if ($error = validate_email($email, $conn)) {
        return $error;
    }
    if ($error = validate_password($password)) {
        return $error;
    }
    if ($error = validate_conf_pass($password, $password_confirm)) {
        return $error;
    }
    return FALSE;
}
function validate_login($email, $password, $conn)
{
    if ($error = validate_required("Email", $email)) {
        return $error;
    }
    if ($error = validate_required("Password", $password)) {
        return $error;
    }

    $data = get_data_users($conn);

    foreach ($data as $key => $value) {
        if ($value["email"] == $email) {
            if (!password_verify($password, $value["password"])) {
                return "Incorrect email or password.";
                }
                $_SESSION["id"]=$value["id"];
                return FALSE;
        }
    }
return "Incorrect email or password.";}

function validate_image($image)
{
    $allowed_extensions = ["jpg", "jpeg", "png", "gif"];

    if ($image["error"] == UPLOAD_ERR_NO_FILE) {
        return "blog image is required.";
    }

    if ($image["error"] !== UPLOAD_ERR_OK) {
        return "Invalid image.";
    }


    if ($image["size"] > 3 * 1024 * 1024) {
        return "Image size is too large. Maximum allowed size is 3 MB.";
    }

    $ext = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_extensions)) {
        return "Invalid image format. Only JPG, JPEG, PNG and GIF files are allowed.";
    }

    return false;
}
function validate_create_blog($title,$content){

    if(empty($title)){
        return "TITLE is required";
    }
    if(empty($content)){
        return "CONTENT is required";
    }
    return false;
}







?>