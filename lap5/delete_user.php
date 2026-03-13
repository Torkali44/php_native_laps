<?php

require_once 'autoloader.php';

use Controllers\UserController;

$controller = new UserController();
$controller->destroy($_GET['username'] ?? '');