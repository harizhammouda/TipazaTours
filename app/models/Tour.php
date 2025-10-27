<?php
// TipazaTours/app/models/Tour.php

require_once ROOT_PATH . '/app/Database.php';

class Tour {
    private $db;
    private $table = 'tours';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // جلب جميع الجولات
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM " . $this->table);
        return $stmt->fetchAll();
    }

    // جلب جولة بواسطة ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    // إضافة جولة جديدة
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO " . $this->table . " (title, location, start_date, end_date, price, description, image_url) VALUES (:title, :location, :start_date, :end_date, :price, :description, :image_url)");
        return $stmt->execute([
            'title' => $data['title'],
            'location' => $data['location'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'price' => $data['price'],
            'description' => $data['description'],
            'image_url' => $data['image_url'] ?? null
        ]);
    }
    // ... داخل class Tour ...

/**
 * حذف جولة بواسطة ID
 * @param int $id
 * @return bool
 */
public function delete($id) {
    $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

    // يمكنك إضافة المزيد من الدوال هنا (تحديث، حذف، بحث...)
}
?>