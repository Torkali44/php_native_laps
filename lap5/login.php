<?php

require_once 'autoloader.php';

use Controllers\AuthController;

$auth = new AuthController();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $auth->login($_POST['username'], $_POST['password']);
} else {
    $auth->showLogin();
}