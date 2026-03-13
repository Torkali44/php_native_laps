<?php

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$address = $_POST['address'];
$country = $_POST['country'];
$gender = $_POST['gender'];
$username = $_POST['username'];
$department = $_POST['department'];

$file = fopen("data.txt", "a");

$data = $fname."|".$lname."|".$address."|".$country."|".$gender."|".$username."|".$department."\n";

fwrite($file, $data);

fclose($file);

echo "User Added Successfully";

?>