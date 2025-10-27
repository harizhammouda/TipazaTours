<?php
// TipazaTours/app/controllers/AuthController.php

require_once ROOT_PATH . '/app/controllers/BaseController.php';
require_once ROOT_PATH . '/app/models/User.php';

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showRegisterForm() {
        $this->view('auth/register');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password']; // يجب إضافة التحقق والتنظيف بشكل أفضل

            if (!$name || !$email || !$password) {
                $this->view('auth/register', ['error' => 'الرجاء ملء جميع الحقول.']);
                return;
            }

            if ($this->userModel->findByEmail($email)) {
                $this->view('auth/register', ['error' => 'البريد الإلكتروني مستخدم بالفعل.']);
                return;
            }

            $data = [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'client'
            ];

            if ($this->userModel->create($data)) {
                // يمكنك تسجيل الدخول تلقائياً أو إعادة توجيهه لصفحة تسجيل الدخول
                $this->redirect('/login');
            } else {
                $this->view('auth/register', ['error' => 'حدث خطأ أثناء التسجيل.']);
            }
        } else {
            $this->redirect('/register'); // إعادة توجيه لنموذج التسجيل إذا كانت ليست POST
        }
    }

    public function showLoginForm() {
        $this->view('auth/login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'];

            if (!$email || !$password) {
                $this->view('auth/login', ['error' => 'الرجاء إدخال البريد الإلكتروني وكلمة المرور.']);
                return;
            }

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // تسجيل الدخول بنجاح - بدء جلسة
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] === 'agent') {
                    $this->redirect('/admin/dashboard'); // لوحة تحكم الوكيل
                } else {
                    $this->redirect('/profile'); // صفحة ملف تعريف العميل
                }
            } else {
                $this->view('auth/login', ['error' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.']);
            }
        } else {
            $this->redirect('/login');
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        $this->redirect('/'); // العودة للصفحة الرئيسية بعد تسجيل الخروج
    }
}
?>