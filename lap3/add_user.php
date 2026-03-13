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

        $sql = "INSERT INTO users 
        (fname,lname,address,country,gender,username,password,department)
        VALUES
        ('$fname','$lname','$address','$country','$gender','$username','$password','$department')";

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

<form method="post">
<input type="text" name="fname" class="form-control mb-3" placeholder="First Name" required>
<input type="text" name="lname" class="form-control mb-3" placeholder="Last Name" required>
<input type="text" name="address" class="form-control mb-3" placeholder="Address" required>
<input type="text" name="country" class="form-control mb-3" placeholder="Country" required>
<input type="text" name="gender" class="form-control mb-3" placeholder="Gender" required>
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<input type="text" name="department" class="form-control mb-3" placeholder="Department" required>

<button class="btn btn-success w-100">Add User</button>
</form>

<div class="text-center mt-3">
<a href="done.php">Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>