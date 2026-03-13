<?php
session_start();
include "dbconnect.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $country = $_POST['country'];
    $gender = $_POST['gender'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $department = $_POST['department'];

    $check = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0){
        $error = "Username already exists";
    } else {
$allowed = ['image/jpeg','image/png'];

if($_FILES['profile']['name'] != ""){

    if(in_array($_FILES['profile']['type'],$allowed)){

        $imageName = time() . "_" . $_FILES['profile']['name'];
        move_uploaded_file($_FILES['profile']['tmp_name'],"uploads/".$imageName);

    } else {
        die("Only JPG and PNG allowed");
    }
}
      $sql = "INSERT INTO users 
(fname,lname,address,country,gender,username,password,department,profile)
VALUES
('$fname','$lname','$address','$country','$gender','$username','$password','$department','$imageName')";

        mysqli_query($conn,$sql);

        header("Location: done.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">
<h3 class="text-center mb-4">Add New User</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post" enctype="multipart/form-data">
<input type="text" name="fname" pattern="^[a-zA-Z]+$"class="form-control mb-3" placeholder="First Name" required>
<small class="text-danger">Name must contain letters only</small>
<input type="text" name="lname" class="form-control mb-3" placeholder="Last Name" required>
<small class="text-danger">Name must contain letters only</small>

<input type="text" name="address" class="form-control mb-3" placeholder="Address" required>
<small class="text-danger">Address is required</small>
<input type="text" name="country" class="form-control mb-3" placeholder="Country" required> 
<small class="text-danger">Country is required</small>
<input type="text" name="gender" class="form-control mb-3" placeholder="Gender" required>
<small class="text-danger">Gender is required</small>
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<small class="text-danger">Username is required</small>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<small class="text-danger">Password is required</small>
<input type="text" name="department" class="form-control mb-3" placeholder="Department" required>
<small class="text-danger">Department is required</small>
<input type="file" name="profile" class="form-control mb-3" accept="image/png, image/jpeg" required>
<small class="text-danger">Profile picture is required (png, jpeg)</small>

<button class="btn btn-success w-100">Add User</button>
</form>

<div class="text-center mt-3">
<a href="done.php">Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>