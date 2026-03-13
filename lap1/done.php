

<?php
echo "<h1>Welcome</h1>";
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$address = $_POST['address'];
$country = $_POST['country'];
$gender = $_POST['gender'];
$username = $_POST['username'];
$department = $_POST['department'];

echo "First Name: $fname<br>";
echo "Last Name: $lname<br>";
echo "Address: $address<br>";
echo "Country: $country<br>";
echo "Gender: $gender<br>";
echo "Username: $username<br>";
echo "Department: $department<br>";

