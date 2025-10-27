<?php $title = "لوحة التحكم"; ?>

<!-- استخدام حاوية ومسافة علوية/سفلية للتناسق -->
<div class="container py-5">

    <h1 class="mb-5 text-center fw-bold">لوحة تحكم الوكيل</h1>

    <!-- تعديل: إضافة حاوية لتضييق المحتوى وتوسيطه -->
    <div class="row justify-content-center">
        <!-- استخدام 11 عمودًا لأن الجدول أعرض قليلاً -->
        <div class="col-lg-11"> 

            <!-- لعرض رسائل النجاح/الخطأ -->
            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['flash_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <div class="card shadow-lg">
                <div class="card-header text-center py-3">
                    <h4 class="mb-0">إدارة الحجوزات</h4>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($bookings)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0 align-middle">
                                <thead>
                                    <tr class="text-center">
                                        <th scope="col" class="ps-4 text-start">#</th>
                                        <th scope="col" class="text-start">اسم العميل</th>
                                        <th scope="col" class="text-start">البريد الإلكتروني</th>
                                        <th scope="col" class="text-start">الجولة المحجوزة</th>
                                        <th scope="col">تاريخ الحجز</th>
                                        <th scope="col">الحالة</th>
                                        <th scope="col">الإجراءات</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                        <tr class="text-center">
                                            <th scope="row" class="ps-4 text-start"><?php echo htmlspecialchars($booking['booking_id']); ?></th>
                                            <td class="text-start"><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                            <td class="text-start"><?php echo htmlspecialchars($booking['client_email']); ?></td>
                                            <td class="text-start"><?php echo htmlspecialchars($booking['tour_title']); ?></td>
                                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($booking['booking_date']))); ?></td>
                                            <td>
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
                                            <td>
                                                <?php if ($booking['status'] === 'pending'): ?>
                                                    <div class="d-inline-flex gap-2">
                                                        <form action="<?php echo url('/admin/bookings/' . $booking['booking_id'] . '/confirm'); ?>" method="POST" class="d-inline">
                                                            <button type="submit" class="btn btn-sm btn-success">تأكيد</button>
                                                        </form>
                                                        <form action="<?php echo url('/admin/bookings/' . $booking['booking_id'] . '/cancel'); ?>" method="POST" class="d-inline">
                                                            <button type="submit" class="btn btn-sm btn-danger">رفض</button>
                                                        </form>
                                                    </div>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-5">
                            <p class="lead">لا توجد أي حجوزات لعرضها حالياً.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>