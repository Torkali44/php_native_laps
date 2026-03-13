<?php

namespace Models;

use Config\Database;

class User {
    private $db;
    private $table = "users";

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function all() {
        $result = $this->db->query("SELECT * FROM {$this->table}");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($data) {
        $fname = $data['fname'];
        $lname = $data['lname'];
        $username = $data['username'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO {$this->table} (fname, lname, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fname, $lname, $username, $password);
        return $stmt->execute();
    }

    public function createExtended($data) {
        $fname = $data['fname'];
        $lname = $data['lname'];
        $address = $data['address'];
        $country = $data['country'];
        $gender = $data['gender'];
        $username = $data['username'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $department = $data['department'];
        $profile = $data['profile'] ?? '';

        $stmt = $this->db->prepare("INSERT INTO {$this->table} (fname, lname, address, country, gender, username, password, department, profile) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $fname, $lname, $address, $country, $gender, $username, $password, $department, $profile);
        return $stmt->execute();
    }

    public function update($username, $data) {
        $fname = $data['fname'];
        $lname = $data['lname'];
        $address = $data['address'] ?? '';
        $country = $data['country'] ?? '';
        $gender = $data['gender'] ?? '';
        $department = $data['department'] ?? '';
        $profile = $data['profile'] ?? null;

        if ($profile !== null) {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET fname=?, lname=?, address=?, country=?, gender=?, department=?, profile=? WHERE username=?");
            $stmt->bind_param("ssssssss", $fname, $lname, $address, $country, $gender, $department, $profile, $username);
        } else {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET fname=?, lname=?, address=?, country=?, gender=?, department=? WHERE username=?");
            $stmt->bind_param("sssssss", $fname, $lname, $address, $country, $gender, $department, $username);
        }
        
        return $stmt->execute();
    }

    public function delete($username) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE username = ?");
        $stmt->bind_param("s", $username);
        return $stmt->execute();
    }

    public function authenticate($username, $password) {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function exists($username) {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
}
