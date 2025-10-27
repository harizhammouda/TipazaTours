<?php $title = "الجولات السياحية"; ?>

<div class="container py-5">
    <!-- تعديل: توسيط العنوان وإضافة مسافة سفلية -->
    <h1 class="mb-5 text-center fw-bold">الجولات السياحية المتاحة</h1>

    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'agent'): ?>
        <div class="text-center mb-5">
            <a href="<?php echo url('/admin/tours/create'); ?>" class="btn btn-primary btn-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16" style="vertical-align: middle; margin-top: -3px;">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3v-3z"/>
                </svg>
                إضافة جولة جديدة
            </a>
        </div>
    <?php endif; ?>

    <?php if (!empty($tours)): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($tours as $tour): ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($tour['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($tour['title']); ?></h5>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars($tour['location']); ?></p>
                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars(mb_substr($tour['description'], 0, 100, 'UTF-8')) . (mb_strlen($tour['description'], 'UTF-8') > 100 ? '...' : ''); ?></p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
    <span class="fs-5 fw-bold text-primary"><?php echo htmlspecialchars(number_format($tour['price'], 2)); ?> د.ج</span>
    
    <!-- حاوية الأزرار -->
    <div class="d-flex gap-2">
        <a href="<?php echo url('/tours/' . $tour['id']); ?>" class="btn btn-sm btn-outline-primary">عرض التفاصيل</a>
        
        <!-- زر الحذف (يظهر للوكيل فقط) -->
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'agent'): ?>
            <form action="<?php echo url('/admin/tours/' . $tour['id'] . '/delete'); ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذه الجولة؟ هذا الإجراء لا يمكن التراجع عنه.');">
                <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
            </form>
        <?php endif; ?>
    </div>
</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            لا توجد جولات متاحة حالياً.
        </div>
    <?php endif; ?>
</div>