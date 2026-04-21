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

function get_data_users($conn){
    try{
        $sql="SELECT  `id`,`name`, `email`, `password` FROM `users`";
        $stmt=$conn->prepare($sql);
        $stmt->execute();
        $data=$stmt->fetchall(PDO::FETCH_ASSOC);
        return $data;
    }
    catch(PDOException $e){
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