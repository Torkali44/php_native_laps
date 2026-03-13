<?php
include "dbconnect.php";

$sql = "SELECT * FROM users";
$result = mysqli_query($conn,$sql);
?>

<h2>All Users</h2>

<table border="1" cellpadding="8">
<tr>
    <th>First</th>
    <th>Last</th>
    <th>Address</th>
    <th>Country</th>
    <th>Gender</th>
    <th>Username</th>
    <th>Password</th>
    <th>Department</th>
    <th>Actions</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?= $row['fname'] ?></td>
<td><?= $row['lname'] ?></td>
<td><?= $row['address'] ?></td>
<td><?= $row['country'] ?></td>
<td><?= $row['gender'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['password'] ?></td>
<td><?= $row['department'] ?></td>

<td>

<form action="delete_user.php" method="post" style="display:inline;">
<input type="hidden" name="username" value="<?= $row['username'] ?>">
<button>Delete</button>
</form>

<form action="update_user.php" method="post" style="display:inline;">
<input type="hidden" name="username" value="<?= $row['username'] ?>">
<button>Update</button>
</form>

<form action="view_user.php" method="post" style="display:inline;">
<input type="hidden" name="username" value="<?= $row['username'] ?>">
<button>View</button>
</form>

</td>
</tr>

<?php } ?>
</table>