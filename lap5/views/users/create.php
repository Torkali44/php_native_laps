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

        <form method="post" enctype="multipart/form-data" action="add_user.php">
            <input type="text" name="fname" pattern="^[a-zA-Z]+$" class="form-control mb-3" placeholder="First Name" required>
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
