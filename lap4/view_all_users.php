<?php
session_start();
include "dbconnect.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$result=$conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3 class="mb-4">All Users</h3>

<table class="table table-bordered table-striped">
<tr>
<th>First</th>
<th>Last</th>
<th>Username</th>
<th>Department</th>
<th>Actions</th>
<th>Profile</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['fname'] ?></td>
<td><?= $row['lname'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['department'] ?></td>

<td>

<a href="view_user.php?username=<?= $row['username'] ?>" 
class="btn btn-info btn-sm">View</a>

<a href="update_user.php?username=<?= $row['username'] ?>" 
class="btn btn-warning btn-sm">Update</a>

<a href="delete_user.php?username=<?= $row['username'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">Delete</a>

</td>
<td>
<img src="uploads/<?= $row['profile'] ?>" width="50" height="50" style="object-fit:cover;border-radius:50%;">
</td>
</tr>
<?php } ?>
</table>

<a href="done.php" class="btn btn-secondary">Back</a>

</body>
</html>