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

        <form method="post" action="register.php">
            <input name="fname" class="form-control mb-2" placeholder="First Name" required value="<?= $data['fname'] ?? '' ?>">
            <?php if(isset($errors['fname'])) echo "<small class='text-danger'>{$errors['fname']}</small>"; ?>

            <input name="lname" class="form-control mb-2" placeholder="Last Name" required value="<?= $data['lname'] ?? '' ?>">
            <?php if(isset($errors['lname'])) echo "<small class='text-danger'>{$errors['lname']}</small>"; ?>

            <input name="username" class="form-control mb-2" placeholder="Username" required value="<?= $data['username'] ?? '' ?>">
            <?php if(isset($errors['username'])) echo "<small class='text-danger'>{$errors['username']}</small>"; ?>

            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <?php if(isset($errors['password'])) echo "<small class='text-danger'>{$errors['password']}</small>"; ?>

            <button class="btn btn-primary w-100 mt-2">Register</button>
        </form>

        <a href="login.php" class="d-block text-center mt-3">Login</a>
    </div>
</div>
</body>
</html>
