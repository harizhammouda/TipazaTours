<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'TipazaTours'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo url('/css/dark-theme.css'); ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo url('/'); ?>"><span class="logo-first-letter">T</span>ipaza<span class="logo-first-letter">T</span>ours</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo url('/'); ?>">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo url('/tours'); ?>">الجولات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo url('/about'); ?>">عنا</a>
                    </li>
                </ul>
                <!-- تعديل: استخدام gap على الحاوية بدلاً من margin على الزر -->
                <div class="d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                مرحباً، <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="<?php echo url('/profile'); ?>">ملفي الشخصي</a></li>
                                <?php if ($_SESSION['user_role'] === 'agent'): ?>
                                    <li><a class="dropdown-item" href="<?php echo url('/admin/dashboard'); ?>">لوحة التحكم</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo url('/logout'); ?>">تسجيل الخروج</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- تعديل: حذف me-3 من هنا -->
                        <a href="<?php echo url('/login'); ?>" class="btn btn-outline-primary btn-sm">تسجيل الدخول</a>
                        <a href="<?php echo url('/register'); ?>" class="btn btn-primary btn-sm">التسجيل</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-shrink-0">
        <?php echo $content; ?>
    </main>

    <footer class="site-footer mt-auto">
       <!-- ... محتوى التذييل كما هو ... -->
       <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>TipazaTours</h5>
                    <p>رحلتك لاكتشاف كنوز تيبازة تبدأ من هنا. نقدم لك تجارب سياحية فريدة لا تُنسى.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>معلومات الاتصال</h5>
                    <ul class="list-unstyled">
                        <li><strong>العنوان:</strong> شارع السياحة، تيبازة، الجزائر</li>
                        <li><strong>الهاتف:</strong> +213 (0) 12 345 678</li>
                        <li><strong>البريد الإلكتروني:</strong> contact@tipazatours.dz</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo url('/'); ?>">الرئيسية</a></li>
                        <li><a href="<?php echo url('/tours'); ?>">الجولات</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> TipazaTours. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>