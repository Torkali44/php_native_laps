<?php
session_start();
include "dbconnect.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username=$_POST['username'];
    $password=$_POST['password'];

    $stmt=$conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result=$stmt->get_result();

    if($result->num_rows>0){
        $user=$result->fetch_assoc();

        if(password_verify($password,$user['password'])){
            $_SESSION['username']=$user['username'];
            $_SESSION['username'] = $username;
            $_SESSION['LAST_ACTIVITY'] = time();
            header("Location: done.php");
            
            exit();
        }else{
            $error="Wrong password";
        }
    }else{
        $error="User not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow">
<h3 class="text-center">Login</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post">
<input name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-success w-100">Login</button>
</form>

<a href="register.php" class="d-block text-center mt-3">Create Account</a>
</div>
</div>
</body>
</html>