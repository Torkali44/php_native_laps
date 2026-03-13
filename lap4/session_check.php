<?php
session_start();

$timeout = 600; 

if(isset($_SESSION['LAST_ACTIVITY']) && 
   (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {

    session_unset();
    session_destroy();
    header("Location: login.php?msg=Session Expired");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>