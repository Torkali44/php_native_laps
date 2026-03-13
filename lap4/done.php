<?php
include "session_check.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow text-center">
<h3>Welcome <?= $_SESSION['username'] ?></h3>
<a href="view_all_users.php" class="btn btn-primary m-2">View Users</a>
<a href="add_user.php" class="btn btn-success m-2">Add User</a>
<a href="logout.php" class="btn btn-danger m-2">Logout</a>
</div>
</div>
</body>
</html>