<?php
include "session_check.php";
include "dbconnect.php";

if(isset($_GET['username'])){

    $stmt=$conn->prepare("SELECT profile FROM users WHERE username=?");
    $stmt->bind_param("s",$_GET['username']);
    $stmt->execute();
    $result=$stmt->get_result();
    $user=$result->fetch_assoc();

    if(file_exists("uploads/".$user['profile'])){
        unlink("uploads/".$user['profile']);
    }

    $stmt=$conn->prepare("DELETE FROM users WHERE username=?");
    $stmt->bind_param("s",$_GET['username']);
    $stmt->execute();
}

header("Location: view_all_users.php");
exit();
?>