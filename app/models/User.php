<?php
// TipazaTours/app/models/User.php

require_once ROOT_PATH . '/app/Database.php';

class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // البحث عن مستخدم بالبريد الإلكتروني
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    // إضافة مستخدم جديد
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO " . $this->table . " (name, email, password, role) VALUES (:name, :email, :password, :role)");
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT), // تشفير كلمة المرور
            'role' => $data['role'] ?? 'client' // الدور الافتراضي هو 'client'
        ]);
    }
    
    // جلب جميع المستخدمين
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT id, name, email, role FROM " . $this->table);
        return $stmt->fetchAll();
    }

    // جلب مستخدم بواسطة ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT id, name, email, role FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    // يمكنك إضافة المزيد من الدوال هنا (تحديث، حذف...)
}
?>