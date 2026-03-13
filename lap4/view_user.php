<?php
session_start();
include "dbconnect.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['username'])){
    $stmt=$conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$_GET['username']);
    $stmt->execute();
    $result=$stmt->get_result();
    $user=$result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>View User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>User Details</h3>
<div class="mb-3">
<img src="uploads/<?= $user['profile'] ?>" width="150" 
style="border-radius:50%; object-fit:cover;">
</div>
<table class="table table-bordered">
<tr><th>First Name</th><td><?= $user['fname'] ?></td></tr>
<tr><th>Last Name</th><td><?= $user['lname'] ?></td></tr>
<tr><th>Username</th><td><?= $user['username'] ?></td></tr>
<tr><th>Address</th><td><?= $user['address'] ?></td></tr>
<tr><th>Country</th><td><?= $user['country'] ?></td></tr>
<tr><th>Gender</th><td><?= $user['gender'] ?></td></tr>
<tr><th>Department</th><td><?= $user['department'] ?></td></tr>
</table>

<a href="view_all_users.php" class="btn btn-secondary">Back</a>

</body>
</html>