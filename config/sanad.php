<?php

return ['currency' => env('SANAD_CURRENCY', 'شيكل'),
    'max_age' => 18,
    'setup' => [
        'admin_email' => env('ADMIN_EMAIL'),
        'admin_password' => env('ADMIN_PASSWORD'),
        'demo' => env('SANAD_DEMO_DATA', false),
        'sponsor_password' => env('DEMO_SPONSOR_PASSWORD'),
    ],
    'orphan_gender' => ['male' => 'ذكر', 'female' => 'أنثى'],
    'orphan_status' => ['active' => 'نشط', 'inactive' => 'غير نشط'],
    'sponsor_status' => ['active' => 'نشط', 'inactive' => 'غير نشط'],
    'sponsorship_type' => ['monthly' => 'شهرية', 'one_time' => 'مرة واحدة'],
    'sponsorship_status' => ['active' => 'نشطة', 'paused' => 'متوقفة', 'completed' => 'منتهية'],
    'need_type' => ['medical' => 'طبي', 'education' => 'تعليمي', 'health' => 'صحي', 'food' => 'غذائي', 'clothing' => 'ملابس', 'other' => 'أخرى'],
    'need_priority' => ['high' => 'عالية', 'medium' => 'متوسطة', 'low' => 'منخفضة'],
    'need_status' => ['pending' => 'معلّق', 'open' => 'مفتوح', 'in_progress' => 'قيد المعالجة', 'completed' => 'مكتمل'],
    'aid_type' => ['cash' => 'نقدية', 'in_kind' => 'عينية', 'education' => 'تعليمي', 'health' => 'صحي', 'food' => 'غذائي', 'clothing' => 'ملابس', 'other' => 'أخرى']];
