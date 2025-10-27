<?php $title = htmlspecialchars($tour['title']); ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <!-- صورة الجولة -->
            <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" class="img-fluid rounded shadow-sm mb-4" alt="<?php echo htmlspecialchars($tour['title']); ?>">
            
            <!-- الوصف الكامل -->
            <h1 class="mb-3"><?php echo htmlspecialchars($tour['title']); ?></h1>
            <p class="lead"><?php echo nl2br(htmlspecialchars($tour['description'])); ?></p>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">تفاصيل الحجز</h4>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>الموقع:</strong>
                            <span><?php echo htmlspecialchars($tour['location']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>تاريخ البدء:</strong>
                            <span><?php echo htmlspecialchars($tour['start_date']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>تاريخ الانتهاء:</strong>
                            <span><?php echo htmlspecialchars($tour['end_date']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>السعر:</strong>
                            <span class="badge bg-success fs-6"><?php echo htmlspecialchars(number_format($tour['price'], 2)); ?> د.ج</span>
                        </li>
                    </ul>
                    <div class="d-grid gap-2 mt-4">
                        <div class="d-grid gap-2 mt-4">
    <?php if (isset($_SESSION['user_id'])): // تحقق مما إذا كان المستخدم مسجلاً دخوله ?>
        <?php if ($_SESSION['user_role'] === 'client'): // تحقق مما إذا كان المستخدم "عميل" ?>
            <form action="<?php echo url('/tours/' . $tour['id'] . '/book'); ?>" method="POST">
                <button type="submit" class="btn btn-primary btn-lg w-100">احجز الآن</button>
            </form>
        <?php else: // إذا كان المستخدم وكيل agent ?>
            <button class="btn btn-secondary btn-lg w-100" disabled>الحجز متاح للعملاء فقط</button>
        <?php endif; ?>
    <?php else: // إذا لم يكن المستخدم مسجلاً دخوله ?>
        <a href="<?php echo url('/login'); ?>" class="btn btn-success btn-lg">سجل الدخول للحجز</a>
    <?php endif; ?>
</div> <!-- سنفعل هذا الزر لاحقاً -->
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="<?php echo url('/tours'); ?>"> &larr; العودة إلى كل الجولات</a>
            </div>
        </div>
    </div>
</div>