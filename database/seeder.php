<?php
// TipazaTours/database/seeder.php

// تضمين ملف التهيئة الرئيسي
require_once __DIR__ . '/../bootstrap.php';

// الحصول على اتصال قاعدة البيانات
$db = Database::getInstance()->getConnection();

echo "بدء إضافة البيانات الأولية...<br>";

// إضافة مستخدمين تجريبيين
try {
    $userModel = new User();

    // حذف المستخدمين الحاليين (اختياري، لتجنب التكرار في كل مرة نشغل فيها الـ seeder)
    $db->exec("DELETE FROM users");
    $db->exec("ALTER TABLE users AUTO_INCREMENT = 1"); // إعادة تعيين الـ ID

    $users = [
        ['name' => 'محمد سعيد', 'email' => 'client@example.com', 'password' => 'password123', 'role' => 'client'],
        ['name' => 'فاطمة الزهراء', 'email' => 'agent@example.com', 'password' => 'admin123', 'role' => 'agent'],
    ];

    foreach ($users as $userData) {
        $userModel->create($userData);
        echo "تم إضافة المستخدم: " . htmlspecialchars($userData['name']) . "<br>";
    }
} catch (Exception $e) {
    echo "خطأ في إضافة المستخدمين: " . $e->getMessage() . "<br>";
}

// إضافة جولات تجريبية (باستخدام البيانات التي زودتني بها عن تيبازة)
try {
    $tourModel = new Tour();

    // حذف الجولات الحالية
    $db->exec("DELETE FROM tours");
    $db->exec("ALTER TABLE tours AUTO_INCREMENT = 1");

    $tours = [
        [
            'title' => 'اكتشاف تيبازة الرومانية',
            'location' => 'تيبازة',
            'start_date' => '2024-06-15',
            'end_date' => '2024-06-16',
            'price' => 2500.00,
            'description' => 'جولة ليومين لاستكشاف الآثار الرومانية في تيبازة، بما في ذلك المسرح والمدرج والضريح الملكي الموريتاني. تتضمن مرشدًا سياحيًا محليًا ووجبات.',
            'image_url' => url('/img/img0.jpg')
        ],
        [
            'title' => 'جمال شرشال والساحل',
            'location' => 'شرشال',
            'start_date' => '2024-07-01',
            'end_date' => '2024-07-01',
            'price' => 1500.00,
            'description' => 'رحلة ليوم واحد إلى مدينة شرشال الساحرة، زيارة الميناء، المتاحف، والمواقع الأثرية. فرصة للاستمتاع بالمناظر البحرية الخلابة.',
            'image_url' => url('/img/img1.jpg') // رابط صورة افتراضي
        ],
        [
            'title' => 'مغامرة جبل شنوة والميناء',
            'location' => 'تيبازة',
            'start_date' => '2024-07-20',
            'end_date' => '2024-07-20',
            'price' => 1800.00,
            'description' => 'جولة مشي على الأقدام حول جبل شنوة مع إطلالات بانورامية على البحر الأبيض المتوسط، ثم زيارة الميناء الصغير لتيبازة وتناول الأسماك الطازجة.',
            'image_url' => url('/img/img2.jpg')// رابط صورة افتراضي
        ],
        [
            'title' => 'استكشاف الضريح الملكي الموريتاني',
            'location' => 'تيبازة',
            'start_date' => '2024-08-05',
            'end_date' => '2024-08-05',
            'price' => 1200.00,
            'description' => 'زيارة خاصة لأحد أكبر وأهم المعالم التاريخية في الجزائر، الضريح الملكي الموريتاني مع شرح مفصل لتاريخه وهندسته المعمارية.',
            'image_url' => url('/img/img3.jpg') // رابط صورة افتراضي
        ],
        [
            'title' => 'غروب الشمس في شاطئ تيبازة',
            'location' => 'تيبازة',
            'start_date' => '2024-08-10',
            'end_date' => '2024-08-10',
            'price' => 800.00,
            'description' => 'جولة مسائية للاسترخاء والاستمتاع بجمال غروب الشمس على شواطئ تيبازة الرملية. تتضمن مشروبات منعشة.',
            'image_url' => url('/img/img4.jpg') // رابط صورة افتراضي
        ]
    ];

    foreach ($tours as $tourData) {
        $tourModel->create($tourData);
        echo "تم إضافة الجولة: " . htmlspecialchars($tourData['title']) . "<br>";
    }
} catch (Exception $e) {
    echo "خطأ في إضافة الجولات: " . $e->getMessage() . "<br>";
}

echo "اكتملت إضافة البيانات الأولية."
?>