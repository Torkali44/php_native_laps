<?php
$username = $_POST['username'];
$newDepartment = $_POST['department'];

$users = file("data.txt");
$file = fopen("data.txt","w");

foreach($users as $user){
    $data = explode("|", trim($user));

    if($data[5] == $username){
        $data[7] = $newDepartment;
        $user = implode("|",$data)."\n";
    }

    fwrite($file,$user);
}

fclose($file);

echo "User Updated";
?>