<?php $title = "تسجيل الدخول"; ?>

<!-- إضافة حاوية ومسافة علوية وسفلية (py-5) -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header text-center py-3">
                    <h4 class="mb-0">تسجيل الدخول إلى حسابك</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?php echo url('/login'); ?>" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <p class="mb-0">ليس لديك حساب؟ <a href="<?php echo url('/register'); ?>" class="fw-bold">التسجيل الآن</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>