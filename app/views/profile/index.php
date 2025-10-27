<?php $title = "ملفي الشخصي"; ?>

<!-- استخدام حاوية ومسافة علوية/سفلية للتناسق مع باقي الصفحات -->
<div class="container py-5">

    <h1 class="mb-4 text-center">مرحباً بك، <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>

    <!-- لعرض رسائل النجاح/الخطأ -->
    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['flash_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['flash_message']); // حذف الرسالة بعد عرضها ?>
    <?php endif; ?>

    <!-- تعديل: إضافة حاوية لتضييق المحتوى وتوسيطه -->
    <div class="row justify-content-center">
        <div class="col-lg-10"> <!-- هذا يحدد عرض المحتوى (10 أعمدة من 12) -->
            <div class="card shadow-lg">
                <div class="card-header text-center py-3">
                    <h4 class="mb-0">حجوزاتي</h4>
                </div>
                <div class="card-body p-0"> <!-- p-0 لإزالة الحشو الافتراضي والسماح للجدول بملء البطاقة -->
                    <?php if (!empty($bookings)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4">#</th>
                                        <th scope="col">عنوان الجولة</th>
                                        <th scope="col">تاريخ الحجز</th>
                                        <th scope="col">السعر</th>
                                        <th scope="col" class="text-center">الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $index => $booking): ?>
                                        <tr>
                                            <th scope="row" class="ps-4"><?php echo $index + 1; ?></th>
                                            <td><?php echo htmlspecialchars($booking['tour_title']); ?></td>
                                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($booking['booking_date']))); ?></td>
                                            <td><?php echo htmlspecialchars(number_format($booking['price'], 2)); ?> د.ج</td>
                                            <td class="text-center">
                                                <?php 
                                                    $statusText = '';
                                                    $statusClass = '';
                                                    switch ($booking['status']) {
                                                        case 'pending':
                                                            $statusText = 'قيد المراجعة';
                                                            $statusClass = 'warning';
                                                            break;
                                                        case 'confirmed':
                                                            $statusText = 'مؤكد';
                                                            $statusClass = 'success';
                                                            break;
                                                        case 'cancelled':
                                                            $statusText = 'ملغى';
                                                            $statusClass = 'danger';
                                                            break;
                                                    }
                                                ?>
                                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-5">
                            <p class="lead mb-4">ليس لديك أي حجوزات حتى الآن.</p>
                            <a href="<?php echo url('/tours'); ?>" class="btn btn-primary">تصفح الجولات وابدأ الحجز</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>