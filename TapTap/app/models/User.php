<?php
require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($username, $email, $password, $full_name, $bio = '') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, full_name, bio) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$username, $email, $hashed_password, $full_name, $bio]);
    }
    
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $full_name, $bio, $profile_image = null) {
        if ($profile_image) {
            $stmt = $this->db->prepare("UPDATE users SET full_name = ?, bio = ?, profile_image = ? WHERE id = ?");
            return $stmt->execute([$full_name, $bio, $profile_image, $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET full_name = ?, bio = ? WHERE id = ?");
            return $stmt->execute([$full_name, $bio, $id]);
        }
    }
    
    public function search($keyword) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username LIKE ? OR full_name LIKE ? ORDER BY created_at DESC LIMIT 20");
        $search = "%$keyword%";
        $stmt->execute([$search, $search]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllUsers($limit = 50) {
        $stmt = $this->db->prepare("SELECT id, username, full_name, profile_image FROM users ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>