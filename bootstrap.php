<?php
// TipazaTours/bootstrap.php

define('ROOT_PATH', __DIR__);

// تحديد عنوان URL الأساسي بشكل ثابت وموثوق
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
// استبدال الشرطة المائلة الخلفية في ROOT_PATH بالأمامية لتوحيد المسارات
$project_root_in_url = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', ROOT_PATH));
define('BASE_URL', $protocol . '://' . $host . $project_root_in_url . '/public');

/**
 * دالة مساعدة لإنشاء روابط URL كاملة وصحيحة
 * @param string $path المسار المطلوب (مثال: '/img/photo.jpg')
 * @return string الرابط الكامل (مثال: 'http://localhost/TipazaTours/public/img/photo.jpg')
 */
function url($path = '') {
    // التأكد من أن المسار يبدأ بـ /
    if ($path && $path[0] !== '/') {
        $path = '/' . $path;
    }
    return BASE_URL . $path;
}
// تفعيل Autoloading بسيط للملفات في مجلدات 'app', 'app/models', 'app/controllers'
spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . '/app/' . $class . '.php',
        ROOT_PATH . '/app/models/' . $class . '.php',
        ROOT_PATH . '/app/controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// تفعيل الجلسات
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once ROOT_PATH . '/app/config/database.php'; // تضمين إعدادات قاعدة البيانات
// Router تم تضمينه بالفعل عبر Autoloading
// Database تم تضمينه بالفعل عبر Autoloading

// ضبط إعدادات عرض الأخطاء (للتطوير فقط)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// تهيئة الاتصال بقاعدة البيانات
// الكائن $db متاح عالمياً عبر Database::getInstance()->getConnection();
// ليس من الضروري تعريفه هنا بشكل مباشر إذا كنت ستستخدمه داخل الـ Models والـ Controllers فقط

// تهيئة الـ Router
$router = new Router();

// يمكنك إضافة توجيهات عامة هنا، أو تركها لـ index.php
?>