<?php

require_once 'autoloader.php';

use Controllers\AuthController;

$auth = new AuthController();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $auth->register($_POST);
} else {
    $auth->showRegister();
}