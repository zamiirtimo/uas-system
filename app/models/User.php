<?php
require_once __DIR__ . '/../../core/Model.php';

class User extends Model {
    protected $table = 'users';
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password, role) 
            VALUES (:name, :email, :password, :role)
        ");
        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role' => $data['role']
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE users SET name = :name, email = :email WHERE id = :id
        ");
        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':id' => $id
        ]);
    }
    
    public function updatePassword($id, $password) {
        $stmt = $this->db->prepare("
            UPDATE users SET password = :password WHERE id = :id
        ");
        return $stmt->execute([
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':id' => $id
        ]);
    }
    
    public function getUsersByRole($role) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE role = :role ORDER BY id DESC");
        $stmt->execute([':role' => $role]);
        return $stmt->fetchAll();
    }
}
?>