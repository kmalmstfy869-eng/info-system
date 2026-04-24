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
        require("views/blog/home.php");
        break;

    case "contact":
        require("views/blog/contact.php");
        break;

    case "about":
        require("views/blog/about.php");
        break;

    case "post":
        require("views/blog/post.php");
        break;

    case "blogs":
        require("views/blog/blogs.php");
        break;

    case "login":
        require("views/auth/login.php");
        break;

    case "register":
        require("views/auth/register.php");
        break;

    case "logout":
        require("controllers/Control_logout.php");
        break;

    case "create_blog":
        require("views/blog/create_blog.php");
        break;

    case "update_blog":
        require("views/blog/update_blog.php");
        break;

    case "ControlRegister":
        require("controllers/ControlRegister.php");
        break;

    case "ControlLogin":
        require("controllers/ControlLogin.php");
        break;

    case "Controlblogs":
        require("controllers/Controll_blogs.php");
        break;


    case "error":
        require("views/blog/mentainance.php");
        break;

    default:
        require("views/blog/home.php");

}


require_once("inc/footer.php");?>
