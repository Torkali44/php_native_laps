<?php
include "dbconnect.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn,query: $check);

    if(mysqli_num_rows($result) > 0){
        $error = "Username already exists";
    } else {

        $sql = "INSERT INTO users (fname,lname,username,password)
                VALUES ('$fname','$lname','$username','$password')";
        mysqli_query($conn,$sql);

        header("Location: login.php");
        exit();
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
<h3 class="text-center mb-4">Register</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post">
<input type="text" name="fname" class="form-control mb-3" placeholder="First Name" required>
<input type="text" name="lname" class="form-control mb-3" placeholder="Last Name" required>
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100">Register</button>
</form>

<div class="text-center mt-3">
<a href="login.php">Already have account? Login</a>
</div>

</div>
</div>

</body>
</html>