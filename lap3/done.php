<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow text-center">

<h2>Welcome <?= $_SESSION['username']; ?> </h2>

<div class="mt-4">
<a href="add_user.php" class="btn btn-primary me-2">Add New User</a>
<a href="view_all_users.php" class="btn btn-secondary me-2">View Users</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

</div>
</div>

</body>
</html>