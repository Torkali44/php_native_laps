<?php

require_once 'autoloader.php';

use Controllers\UserController;

$controller = new UserController();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller->update($_GET['username'], $_POST, $_FILES);
} else {
    $controller->edit($_GET['username'] ?? '');
}