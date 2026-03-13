<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $users = file("data.txt");
    $loginSuccess = false;

    foreach($users as $user){
        $data = explode("|", trim($user));

        if($data[5] === $username && $data[6] === $password){
            $loginSuccess = true;
            break;
        }
    }

    if($loginSuccess){
        header("Location: done.php");
        exit();
    } else {
        echo "Wrong username or password";
    }
}
?>

<h2>Login</h2>
<form method="post">
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>