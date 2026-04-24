<?php
if (!isset($_SESSION["id"])) {
    header("Location:../index.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:../index.php");
    exit;
}

$action = $_GET["action"];

if ($action == "store") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $image = $_FILES["image"];

    $_SESSION["blog"] = [
        "title" => $title,
        "content" => $content

    ];

    if ($error = validate_create_blog($title, $content)) {
        set_message("error", $error, "index.php?page=create_blog");
    }
    if ($error = validate_image($image)) {
        set_message("error", $error, "index.php?page=create_blog");
    }
    if ($success = create_blog($title, $content, $image, $_SESSION["id"], $conn)) {
        set_message("success", $success, "index.php?page=create_blog");
    }

} elseif ($action == "delete") {
    $id = $_POST["id"] ?? null;

    if (!isset($id) || empty($id)) {
        set_message("error", "Invalid request (No ID sent)", "index.php?page=blogs");
    }
    if ($error = del_blog($id, $conn)) {
        set_message("error", $error, "index.php?page=blogs");
    }
    set_message("success", "blog deleted successfully", "index.php?page=blogs");

} elseif ($action == "edit") {

    $id = $_POST["id"] ?? null;

    if (!$id) {
        set_message("error", "Invalid blog ID", "index.php?page=blogs");
    }

    $title = $_POST["title"];
    $content = $_POST["content"];
    $image = $_FILES["image"] ?? null;

    $_SESSION["blog"] = [
        "title" => $title,
        "content" => $content
    ];


    if ($error = validate_create_blog($title, $content)) {
        set_message("error", $error, "index.php?page=update_blog&id=$id");
    }

    $data = get_one_blog($id, $conn);

    if (!$data) {
        set_message("error", "Blog not found", "index.php?page=blogs");
    }

    if (!isset($image) || $image["error"] == UPLOAD_ERR_NO_FILE) {

        $filename = $data["image"];

    } else {

        if ($error = validate_image($image)) {
            set_message("error", $error, "index.php?page=update_blog&id=$id");
        }

        $filename = uniqid("", true) . "." . strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));

        $uploadPath = "public/assets/img/" . $filename;


        if (!move_uploaded_file($image["tmp_name"], $uploadPath)) {
            set_message("error", "Image upload failed", "index.php?page=update_blog&id=$id");
        }

        $oldPath = "public/assets/img/" . $data["image"];

        if (!empty($data["image"]) && file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    $result = update_blog(
        $title,
        $content,
        $filename,
        $conn,
        $id
    );

    unset($_SESSION["blog"]);

    set_message("success", $result, "index.php?page=blogs");


} else {
    header("Location: index.php?page=error");
    exit;
}
;

?>