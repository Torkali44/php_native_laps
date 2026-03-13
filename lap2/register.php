<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $address = trim($_POST['address']);
    $country = trim($_POST['country']);
    $gender = trim($_POST['gender']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $department = trim($_POST['department']);

    if(!file_exists("data.txt")){
        fopen("data.txt","w");
    }

    $users = file("data.txt");
    foreach($users as $user){

        $data = explode("|", trim($user));
    
        if(count($data) >= 6 && isset($data[5])){
            if($data[5] === $username){
                echo "Username already exists";
                exit();
            }
        }
    }

    $file = fopen("data.txt", "a");
    $dataLine = $fname."|".$lname."|".$address."|".$country."|".$gender."|".$username."|".$password."|".$department."\n";
    fwrite($file, $dataLine);
    fclose($file);

    echo "Registered Successfully";
}
?>

<h2>Register</h2>
<form method="post" >
    <input type="text" name="fname" placeholder="First Name" required>
    <input type="text" name="lname" placeholder="Last Name" required>
    <input type="text" name="address" placeholder="Address" required>

    <select name="country" required>
        <option value="Egypt">Egypt</option>
        <option value="KSA">KSA</option>
        <option value="UK">UK</option>
    </select>

    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female" required> Female

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="department" placeholder="Department" required>

    <button type="submit">Register</button>
</form>