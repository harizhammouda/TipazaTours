<?php
// TipazaTours/app/controllers/AdminController.php

class AdminController extends BaseController {
    public function confirmBooking($bookingId) {
        $bookingModel = new Booking();
        if ($bookingModel->updateStatus($bookingId, 'confirmed')) {
            $_SESSION['flash_message'] = "تم تأكيد الحجز بنجاح.";
        } else {
            $_SESSION['flash_message'] = "حدث خطأ أثناء تأكيد الحجز.";
        }
        $this->redirect('/admin/dashboard');
    }
    
    public function __construct() {
        // التحقق من أن المستخدم لديه صلاحيات "وكيل"
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'agent') {
            // إذا لم يكن وكيلاً، أظهر صفحة خطأ 403 (ممنوع الوصول) أو أعد توجيهه
            http_response_code(403);
            // يمكنك إنشاء واجهة 403 مخصصة هنا
            die('<h1>403 Forbidden</h1><p>You do not have permission to access this page.</p>');
        }
    }

    public function dashboard() {
        // جلب جميع الحجوزات لعرضها
        $bookingModel = new Booking();
        $allBookings = $bookingModel->getAllBookingsWithDetails();

        // تحميل واجهة لوحة التحكم وتمرير البيانات لها
        $this->view('admin/dashboard', [
            'bookings' => $allBookings
        ]);
    } 
    public function cancelBooking($bookingId) {
        $bookingModel = new Booking();
        if ($bookingModel->updateStatus($bookingId, 'cancelled')) {
            $_SESSION['flash_message'] = "تم رفض الحجز بنجاح.";
        } else {
            $_SESSION['flash_message'] = "حدث خطأ أثناء رفض الحجز.";
        }
        $this->redirect('/admin/dashboard');
    }
    public function showCreateTourForm() {
    $this->view('admin/tours/create');
}

/**
 * تخزين الجولة الجديدة في قاعدة البيانات
 */
/**
 * تخزين الجولة الجديدة في قاعدة البيانات
 */
/**
 * تخزين الجولة الجديدة في قاعدة البيانات
 */
public function storeTour() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect('/');
        return;
    }

    $image_url = null;

    if (isset($_FILES['tour_image']) && $_FILES['tour_image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['tour_image'];
        $uploadDir = ROOT_PATH . '/public/img/';
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['flash_message'] = "خطأ: نوع الملف غير مسموح به. الرجاء رفع صورة (JPG, PNG, WebP).";
            $this->redirect('/admin/tours/create');
            return;
        }

        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            $_SESSION['flash_message'] = "خطأ: حجم الملف يتجاوز الحد المسموح به (2MB).";
            $this->redirect('/admin/tours/create');
            return;
        }

        $fileName = time() . '-' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $image_url = url('/img/' . $fileName);
        } else {
            $_SESSION['flash_message'] = "عذراً، حدث خطأ أثناء رفع الصورة.";
            $this->redirect('/admin/tours/create');
            return;
        }
    }

    // --- التعديل هنا: استبدال FILTER_SANITIZE_STRING بالطريقة الحديثة ---
    $data = [
        // htmlspecialchars يقوم بنفس وظيفة الحماية عند العرض، وهو الخيار الأفضل
        'title' => trim($_POST['title']),
        'location' => trim($_POST['location']),
        'start_date' => $_POST['start_date'],
        'end_date' => $_POST['end_date'],
        'price' => filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT),
        'description' => trim($_POST['description']),
        'image_url' => $image_url
    ];
    // ----------------------------------------------------------------

    $tourModel = new Tour();
    if ($tourModel->create($data)) {
        $_SESSION['flash_message'] = "تمت إضافة الجولة الجديدة بنجاح!";
        $this->redirect('/tours');
    } else {
        $_SESSION['flash_message'] = "حدث خطأ أثناء حفظ بيانات الجولة.";
        $this->redirect('/admin/tours/create');
    }
}
// ... داخل class AdminController ...

/**
 * حذف جولة من قاعدة البيانات
 * @param int $tourId
 */
public function deleteTour($tourId) {
    $tourModel = new Tour();
    
    // يمكنك إضافة تحقق هنا للتأكد من أن الجولة موجودة قبل محاولة حذفها
    
    if ($tourModel->delete($tourId)) {
        $_SESSION['flash_message'] = "تم حذف الجولة بنجاح.";
    } else {
        $_SESSION['flash_message'] = "حدث خطأ أثناء محاولة حذف الجولة.";
    }
    $this->redirect('/tours');
}

}
?>