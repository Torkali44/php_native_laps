<?php
namespace Controllers;
use Models\User;
class AuthController extends Controller {
private $userModel;
public function __construct() {
    $this->userModel = new User();
}
public function showRegister() {
    $this->view('auth/register');
}
public function register($data) {
    $errors = [];
    if(!preg_match("/^[a-zA-Z]+$/", $data['fname'])) $errors['fname'] = "First name letters only";
    if(!preg_match("/^[a-zA-Z]+$/", $data['lname'])) $errors['lname'] = "Last name letters only";
    if(!preg_match('/^[a-z0-9_]{8}$/', $data['password'])) $errors['password'] = "Password must be 8 chars (lowercase, number, _)";

    if (empty($errors)) {
        if ($this->userModel->exists($data['username'])) {
            $errors['username'] = "Username already exists";
        } else {
            if ($this->userModel->create($data)) {
                $this->redirect('login.php');
            }
        }
    }
    $this->view('auth/register', ['errors' => $errors]);
}
public function showLogin() {
    $this->view('auth/login');
}
public function login($username, $password) {
    $user = $this->userModel->authenticate($username, $password);
    if ($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['username'] = $user['username'];
        $this->redirect('done.php');
    } else {
        $this->view('auth/login', ['error' => 'Invalid username or password']);
    }
}
public function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    $this->redirect('login.php');
}
}
