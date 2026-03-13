<?php

$username = $_POST['username'];
$users = file("data.txt");

foreach($users as $user){

    $data = explode("|", trim($user));

    if(count($data) >= 8 && $data[5] == $username){

        echo "<h2>User Details</h2>";
        echo "First Name: ".$data[0]."<br>";
        echo "Last Name: ".$data[1]."<br>";
        echo "Address: ".$data[2]."<br>";
        echo "Country: ".$data[3]."<br>";
        echo "Gender: ".$data[4]."<br>";
        echo "Username: ".$data[5]."<br>";
        echo "Department: ".$data[7]."<br>";

        break;
    }
}
?>