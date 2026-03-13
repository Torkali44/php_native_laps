<?php
include "dbconnect.php";

if(isset($_POST['username']) && !isset($_POST['update'])){

    $username = $_POST['username'];
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
}
?>

<?php if(isset($row)){ ?>

<h2>Update User</h2>
<form method="post">

<input type="hidden" name="old_username" value="<?= $row['username'] ?>">

<input type="text" name="fname" value="<?= $row['fname'] ?>" required>
<input type="text" name="lname" value="<?= $row['lname'] ?>" required>
<input type="text" name="address" value="<?= $row['address'] ?>" required>
<input type="text" name="country" value="<?= $row['country'] ?>" required>
<input type="text" name="gender" value="<?= $row['gender'] ?>" required>
<input type="text" name="username" value="<?= $row['username'] ?>" required>
<input type="text" name="password" value="<?= $row['password'] ?>" required>
<input type="text" name="department" value="<?= $row['department'] ?>" required>

<button name="update">Update</button>
</form>

<?php } ?>

<?php
if(isset($_POST['update'])){

$old_username = $_POST['old_username'];

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$address = $_POST['address'];
$country = $_POST['country'];
$gender = $_POST['gender'];
$username = $_POST['username'];
$password = $_POST['password'];
$department = $_POST['department'];

$sql = "UPDATE users SET
fname='$fname',
lname='$lname',
address='$address',
country='$country',
gender='$gender',
username='$username',
password='$password',
department='$department'
WHERE username='$old_username'";

mysqli_query($conn,$sql);

header("Location: view_all_users.php");
exit();
}
?>