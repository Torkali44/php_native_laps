<?php
$username = $_POST['username'];

$users = file("data.txt");
$file = fopen("data.txt","w");

foreach($users as $user){
    $data = explode("|", trim($user));

    if($data[5] != $username){
        fwrite($file,$user);
    }
}

fclose($file);

echo "User Deleted ";
?>