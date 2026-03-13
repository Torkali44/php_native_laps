<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $country = $_POST['country'];
    $gender = $_POST['gender'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $department = $_POST['department'];

    $users = file("data.txt");
    foreach($users as $user){
        $data = explode("|", trim($user));
        if($data[5] === $username){
            echo "Username already exists";
            exit();
        }
    }

    $file = fopen("data.txt","a");
    $line = $fname."|".$lname."|".$address."|".$country."|".$gender."|".$username."|".$password."|".$department."\n";
    fwrite($file,$line);
    fclose($file);

    echo "User Added Successfully";
}
?>

<h2>Add User</h2>
<form method="post" action="done.php">
    <input type="text" name="fname" placeholder="First Name" required>
    <input type="text" name="lname" placeholder="Last Name" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="country" placeholder="Country" required>
    <input type="text" name="gender" placeholder="Gender" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="department" placeholder="Department" required>
    <button>Add</button>
</form>