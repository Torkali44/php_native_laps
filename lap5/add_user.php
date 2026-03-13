<?php

require_once 'autoloader.php';

use Controllers\UserController;

$controller = new UserController();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller->store($_POST, $_FILES);
} else {
    $controller->create();
}