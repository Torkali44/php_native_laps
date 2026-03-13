<?php

require_once 'autoloader.php';

use Controllers\DashboardController;

$controller = new DashboardController();
$controller->index();