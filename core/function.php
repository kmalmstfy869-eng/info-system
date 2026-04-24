<?php

function set_message($type, $massege, $path)
{
    $_SESSION["message"] = [
        "type" => $type,
        "text" => $massege
    ];
    header("location:$path");
    exit;
}
;
function get_message()
{
    if (isset($_SESSION["message"])) {
        $type = $_SESSION["message"]["type"];
        $text = $_SESSION["message"]["text"];
        echo "<div class='{$type}-message'>{$text}</div>";
        unset($_SESSION['message']);
    }
}

function get_data_users($conn)
{
    try {
        $sql = "SELECT  `id`,`name`, `email`, `password` FROM `users`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchall(PDO::FETCH_ASSOC);
        return $data;
    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }
}

function register($name, $email, $password, $conn)
{
    $password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO 
	`users`
    	( `name`, `email`, `password`) 
VALUES 
	    (?,?,?)";


        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $email, $password]);

        $_SESSION["id"] = $conn->lastInsertId();
        unset($_SESSION["data"]);
        return "user registered successfully";

    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }


}

function get_data_blogs($conn, $id)
{
    try {
        $sql = "SELECT  `id`,`title`, `content`, `image`, `create_at` FROM `posts` where `id_user`=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetchall(PDO::FETCH_ASSOC);
        return $data;
    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }
}

function get_one_blog($id, $conn)
{
    try {
        $stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND id_user = ?");
        $stmt->execute([$id, $_SESSION['id']]);
        $blog = $stmt->fetch();
        return $blog;
    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }
}
function create_blog($title, $content, $image, $id_user, $conn)
{
    try {
        $filename = uniqid("", true) . "." . strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));
        move_uploaded_file($image["tmp_name"], "public/assets/img/" . $filename);

        $sql = "INSERT INTO `posts`( `id_user`, `title`, `content`, `image`) 
        VALUES (?,?,?,?)";


        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_user, $title, $content, $filename]);

        unset($_SESSION["blog"]);
        return "blog created successfully";

    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }


}
;
function update_blog($title, $content, $filename, $conn, $id)
{
    try {

        $sql = "UPDATE posts SET 
        title = ?,
        content = ?,
        image = ?,
        create_at = ?
        WHERE id = ? AND id_user = ?";


        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $title,
            $content,
            $filename,
            date("Y-m-d H:i:s"),
            $id,
            $_SESSION["id"]
        ]);

        unset($_SESSION["blog"]);
        return "blog updated successfully";

    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }


}
;


function del_blog($id, $conn)
{
    try {
        $blog = get_one_blog($id, $conn);

        if (!$blog) {
            return "Blog not found or not yours";
        }

        $path = "public/assets/img/" . $blog["image"];
        if (!empty($blog["image"]) && file_exists($path)) {
            unlink($path);
        }

        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND id_user = ?");
        $stmt->execute([$id, $_SESSION['id']]);

        return false;

    } catch (PDOException $e) {
        header("Location: index.php?page=error");
        exit;
    }
}
?>