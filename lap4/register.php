<?php
include "dbconnect.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $errors = [];

    if(!preg_match("/^[a-zA-Z]+$/",$fname))
        $errors['fname']="First name letters only";

    if(!preg_match("/^[a-zA-Z]+$/",$lname))
        $errors['lname']="Last name letters only";

    if(!preg_match('/^[a-z0-9_]{8}$/',$password))
        $errors['password']="Password must be 8 chars (lowercase, number, _)";

    if(empty($errors)){

        $stmt=$conn->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows>0){
            $errors['username']="Username already exists";
        }else{
            $hashed=password_hash($password,PASSWORD_DEFAULT);

            $stmt=$conn->prepare("INSERT INTO users(fname,lname,username,password)
                                  VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$fname,$lname,$username,$hashed);
            $stmt->execute();

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow">
<h3 class="text-center">Register</h3>

<form method="post">
<input name="fname" class="form-control mb-2" placeholder="First Name" required>
<small class="text-danger">Letters only</small>
<?php if(isset($errors['fname'])) echo "<small class='text-danger'>{$errors['fname']}</small>"; ?>

<input name="lname" class="form-control mb-2" placeholder="Last Name" required>
<small class="text-danger">Letters only</small>
<?php if(isset($errors['lname'])) echo "<small class='text-danger'>{$errors['lname']}</small>"; ?>

<input name="username" class="form-control mb-2" placeholder="Username" required>
<small class="text-danger">Must be unique</small>
<?php if(isset($errors['username'])) echo "<small class='text-danger'>{$errors['username']}</small>"; ?>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<small class="text-danger">8 chars: lowercase, number, _</small>
<?php if(isset($errors['password'])) echo "<small class='text-danger'>{$errors['password']}</small>"; ?>

<button class="btn btn-primary w-100 mt-2">Register</button>
</form>

<a href="login.php" class="d-block text-center mt-3">Login</a>
</div>
</div>
</body>
</html>