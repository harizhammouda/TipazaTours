<?php
// TipazaTours/public/index.php

require_once '../bootstrap.php'; // يتضمن الآن Autoloader و session_start()

// تهيئة المتحكمات


// تعريف المسارات
$router->get('/', [HomeController::class, 'index']); // الصفحة الرئيسية
$router->get('/about', [HomeController::class, 'about']); // صفحة عن التطبيق

// مسارات الجولات
$router->get('/tours', [TourController::class, 'index']); // عرض جميع الجولات
$router->get('/tours/{id}', [TourController::class, 'show']);
$router->post('/tours/{id}/book', [BookingController::class, 'create']);
// $router->get('/tours/{id}', [$tourController, 'show']); // لعرض جولة واحدة - سيتطلب تعديل الـ Router ليدعم المتغيرات في المسارات

// مسارات المصادقة
$router->get('/register', [AuthController::class, 'showRegisterForm']);
$router->post('/register', [AuthController::class, 'register']);

$router->get('/login', [AuthController::class, 'showLoginForm']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/logout', [AuthController::class, 'logout']);

// مسار الملف الشخصي
$router->get('/profile', [ProfileController::class, 'index']);

$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);

// مسار لوحة تحكم الوكيل
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);

// <<-- أضف هذين المسارين -->>
$router->post('/admin/bookings/{id}/confirm', [AdminController::class, 'confirmBooking']);
$router->post('/admin/bookings/{id}/cancel', [AdminController::class, 'cancelBooking']);

$router->get('/admin/tours/create', [AdminController::class, 'showCreateTourForm']);
$router->post('/admin/tours/store', [AdminController::class, 'storeTour']);

$router->post('/admin/tours/{id}/delete', [AdminController::class, 'deleteTour']);
// ...



$router->resolve();
?>