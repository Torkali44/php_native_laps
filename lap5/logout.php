<?php

require_once 'autoloader.php';

use Controllers\AuthController;

$auth = new AuthController();
$auth->logout();