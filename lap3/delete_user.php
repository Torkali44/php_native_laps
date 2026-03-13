<?php
include "dbconnect.php";

$username = $_POST['username'];

$sql = "DELETE FROM users WHERE username='$username'";
mysqli_query($conn,$sql);

header("Location: view_all_users.php");
exit();
?>