<?php
// TipazaTours/app/controllers/BookingController.php

class BookingController extends BaseController {
    private $bookingModel;

    public function __construct() {
        // التحقق من أن المستخدم مسجل دخوله قبل القيام بأي عملية حجز
        if (!isset($_SESSION['user_id'])) {
            // إذا لم يكن مسجلاً، أعد توجيهه لصفحة تسجيل الدخول
            $this->redirect('/login');
        }
        $this->bookingModel = new Booking();
    }

    /**
     * إنشاء حجز جديد لجولة معينة
     * @param int $tourId
     */
    public function create($tourId) {
        $userId = $_SESSION['user_id'];

        // التحقق من أن المستخدم لا يقوم بحجز نفس الجولة مرتين (اختياري)
        // يمكنك إضافة هذا المنطق لاحقاً

        if ($this->bookingModel->create($userId, $tourId)) {
            // تم الحجز بنجاح
            // يمكنك استخدام جلسات flash messages لعرض رسالة نجاح
            $_SESSION['flash_message'] = "تم تأكيد حجزك بنجاح! يمكنك مراجعة حجوزاتك في ملفك الشخصي.";
            $this->redirect('/profile');
        } else {
            // حدث خطأ
            // يمكنك عرض رسالة خطأ
            $_SESSION['flash_message'] = "عذراً، حدث خطأ أثناء محاولة الحجز. يرجى المحاولة مرة أخرى.";
            $this->redirect('/tours/' . $tourId); // العودة لصفحة الجولة
        }
    }
}
?>