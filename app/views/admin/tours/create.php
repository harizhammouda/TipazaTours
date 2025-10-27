<?php $title = "إضافة جولة جديدة"; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header text-center py-3">
                    <h4 class="mb-0">نموذج إضافة جولة جديدة</h4>
                </div>
                <div class="card-body p-4">
                    <!-- تعديل 1: إضافة enctype="multipart/form-data" للسماح برفع الملفات -->
                    <form action="<?php echo url('/admin/tours/store'); ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">عنوان الجولة</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">الموقع</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">تاريخ البدء</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">تاريخ الانتهاء</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">السعر (د.ج)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                        </div>
                        
                        <!-- تعديل 2: تغيير حقل رابط الصورة إلى حقل رفع ملف -->
                        <div class="mb-3">
                            <label for="tour_image" class="form-label">صورة الجولة</label>
                            <input type="file" class="form-control" id="tour_image" name="tour_image" accept="image/jpeg, image/png, image/webp">
                            <div class="form-text">اختر صورة بتنسيق (JPG, PNG, WebP) بحجم لا يتجاوز 2MB.</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف الكامل</label>
                            <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?php echo url('/tours'); ?>" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">حفظ الجولة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>