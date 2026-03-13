<?php

namespace Controllers;

class DashboardController extends Controller {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['username'])) {
            $this->redirect('login.php');
        }
        
        $this->view('dashboard', ['username' => $_SESSION['username']]);
    }
}
