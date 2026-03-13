<?php
include "dbconnect.php";

$username = $_POST['username'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>
<table border="1">
<tr><th>Field</th><th>Value</th></tr>
<tr><td>First Name</td><td><?= $row['fname'] ?></td></tr>
<tr><td>Last Name</td><td><?= $row['lname'] ?></td></tr>
<tr><td>Address</td><td><?= $row['address'] ?></td></tr>
<tr><td>Country</td><td><?= $row['country'] ?></td></tr>
<tr><td>Gender</td><td><?= $row['gender'] ?></td></tr>
<tr><td>Username</td><td><?= $row['username'] ?></td></tr>
<tr><td>Department</td><td><?= $row['department'] ?></td></tr>
</table>