<?php
// TipazaTours/app/models/Booking.php

require_once ROOT_PATH . '/app/Database.php';

class Booking {
    private $db;
    private $table = 'bookings';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // جلب جميع الحجوزات مع تفاصيل المستخدم والجولة
    public function getAllBookingsWithDetails() {
        $stmt = $this->db->query("
            SELECT 
                b.id AS booking_id, b.booking_date, b.status,
                u.name AS client_name, u.email AS client_email,
                t.title AS tour_title, t.location AS tour_location, t.start_date, t.end_date, t.price
            FROM " . $this->table . " b
            JOIN users u ON b.user_id = u.id
            JOIN tours t ON b.tour_id = t.id
            ORDER BY b.booking_date DESC
        ");
        return $stmt->fetchAll();
    }

    // جلب حجوزات مستخدم معين
    public function getUserBookings($userId) {
        $stmt = $this->db->prepare("
            SELECT 
                b.id AS booking_id, b.booking_date, b.status,
                t.title AS tour_title, t.location AS tour_location, t.start_date, t.end_date, t.price
            FROM " . $this->table . " b
            JOIN tours t ON b.tour_id = t.id
            WHERE b.user_id = :user_id
            ORDER BY b.booking_date DESC
        ");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // إضافة حجز جديد
    public function create($userId, $tourId) {
        $stmt = $this->db->prepare("INSERT INTO " . $this->table . " (user_id, tour_id) VALUES (:user_id, :tour_id)");
        return $stmt->execute([
            'user_id' => $userId,
            'tour_id' => $tourId
        ]);
    }
    
    // تحديث حالة الحجز
    public function updateStatus($bookingId, $status) {
        $stmt = $this->db->prepare("UPDATE " . $this->table . " SET status = :status WHERE id = :booking_id");
        return $stmt->execute([
            'status' => $status,
            'booking_id' => $bookingId
        ]);
    }

    // يمكنك إضافة المزيد من الدوال هنا
}
?>