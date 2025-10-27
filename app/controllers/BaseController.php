<?php
// TipazaTours/app/controllers/BaseController.php

class BaseController {
    protected function view($path, $data = []) {
        // تحويل مفاتيح المصفوفة $data إلى متغيرات يمكن استخدامها مباشرة في الـ view
        extract($data); 

        // بدء التخزين المؤقت للإخراج
        ob_start();
        // تضمين الواجهة الفعلية، محتواها سيتم تخزينه في الذاكرة المؤقتة
        require ROOT_PATH . '/app/views/' . $path . '.php';
        // الحصول على المحتوى من الذاكرة المؤقتة
        $content = ob_get_clean();

        // تضمين التخطيط الرئيسي، الذي سيقوم بعرض $content
        require ROOT_PATH . '/app/views/layouts/main.php';
    }

    protected function redirect($path) {
    header("Location: " . url($path)); // استخدم دالة url() هنا
    exit();
    }
}
?>