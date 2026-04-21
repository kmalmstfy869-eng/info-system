<?php
session_start();
require_once("inc/nav.php");
require_once("confing/db.php");
require_once("core/validation.php");
require_once("core/function.php");

get_message();
$page = isset($_GET["page"]) ? $_GET["page"] : "home";


switch ($page) {
    case "home":
        require("views/personal_website/home.php");
        break;

    case "contact":
        require("views/personal_website/contact.php");
        break;

    case "about":
        require("views/personal_website/about.php");
        break;

    case "post":
        require("views/personal_website/post.php");
        break;

    case "login":
        require("views/auth/login.php");
        break;

    case "register":
        require("views/auth/register.php");
        break;

    case "ControlRegister":
        require("controllers/ControlRegister.php");
        break;

    case "ControlLogin":
        require("controllers/ControlLogin.php");
        break;

    case "logout":
        require("controllers/Control_logout.php");
        break;

    case "error":
        require("views/personal_website/mentainance.php");
        break;

    default:
        require("views/personal_website/home.php");

}



require_once("inc/footer.php");

