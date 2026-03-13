<?php

namespace Controllers;

use Models\User;

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index() {
        $this->checkAuth();
        $users = $this->userModel->all();
        $this->view('users/index', ['users' => $users]);
    }

    public function show($username) {
        $this->checkAuth();
        $user = $this->userModel->findByUsername($username);
        $this->view('users/show', ['user' => $user]);
    }

    public function edit($username) {
        $this->checkAuth();
        $user = $this->userModel->findByUsername($username);
        $this->view('users/edit', ['user' => $user]);
    }

    public function create() {
        $this->checkAuth();
        $this->view('users/create');
    }

    public function store($data, $files) {
        $this->checkAuth();
        $error = "";
        
        if ($this->userModel->exists($data['username'])) {
            $error = "Username already exists";
        } else {
            $imageName = "";
            if (isset($files['profile']) && $files['profile']['name'] != "") {
                $ext = pathinfo($files['profile']['name'], PATHINFO_EXTENSION);
                $imageName = time() . "_" . $data['username'] . "." . $ext;
                move_uploaded_file($files['profile']['tmp_name'], __DIR__ . "/../../uploads/" . $imageName);
            }

            $data['profile'] = $imageName;
            $this->userModel->createExtended($data);
            $this->redirect('done.php');
        }
        $this->view('users/create', ['error' => $error]);
    }

    public function update($username, $data, $files) {
        $this->checkAuth();
        $user = $this->userModel->findByUsername($username);
        $error = "";
        
        if (empty($data['fname']) || empty($data['lname']) || empty($data['username'])) {
            $error = "First name, Last name and Username are required!";
        } else {
            $imageName = null;
            if (isset($files['profile']) && $files['profile']['name'] != "") {
                $allowed_mime = ['image/jpeg', 'image/png'];
                $allowed_ext = ['jpg', 'jpeg', 'png'];
                $file_tmp = $files['profile']['tmp_name'];
                $file_name = $files['profile']['name'];
                $file_type = $files['profile']['type'];
                $file_size = $files['profile']['size'];

                if ($file_size > 5 * 1024 * 1024) {
                    $error = "File size exceeds 5MB limit!";
                } elseif (!in_array($file_type, $allowed_mime)) {
                    $error = "Only JPG and PNG images are allowed!";
                } else {
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    if (!in_array($file_ext, $allowed_ext)) {
                        $error = "Invalid file extension!";
                    } else {
                        $imageName = time() . "_" . uniqid() . "." . $file_ext;
                        if (move_uploaded_file($file_tmp, __DIR__ . "/../../uploads/" . $imageName)) {
                            if (!empty($user['profile']) && file_exists(__DIR__ . "/../../uploads/" . $user['profile'])) {
                                unlink(__DIR__ . "/../../uploads/" . $user['profile']);
                            }
                        } else {
                            $error = "Failed to upload file.";
                            $imageName = null;
                        }
                    }
                }
            }

            if (empty($error)) {
                $updateData = [
                    'fname' => $data['fname'],
                    'lname' => $data['lname'],
                    'address' => $data['address'],
                    'country' => $data['country'],
                    'gender' => $data['gender'],
                    'department' => $data['department'],
                    'profile' => $imageName
                ];
                $this->userModel->update($username, $updateData);
                $this->redirect('view_all_users.php');
            }
        }
        
        $this->view('users/edit', ['user' => $user, 'error' => $error]);
    }

    public function destroy($username) {
        $this->checkAuth();
        $this->userModel->delete($username);
        $this->redirect('view_all_users.php');
    }

    private function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['username'])) {
            $this->redirect('login.php');
        }
    }
}
