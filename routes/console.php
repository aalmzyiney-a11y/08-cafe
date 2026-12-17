<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| تحديث مسارات الصور الافتراضية إلى الصور الواقعية (WebP)
|--------------------------------------------------------------------------
| يُشغَّل مرة واحدة بعد استبدال ملفات المشروع عند من ثبّت النسخة الأولى
| (التي كانت صورها رسومات SVG)، فيحدّث مسارات الصور في قاعدة البيانات
| دون حذف أي بيانات أو تعديلات أجراها المدير. آمن للتشغيل أكثر من مرة.
*/
Artisan::command('cafe:update-images', function () {
    // خريطة: اسم الملف القديم (SVG) => اسم الملف الجديد (WebP)
    $map = [
        'images/cafe-latte.svg' => 'images/cafe-latte.webp',
        'images/kunafa-balls.svg' => 'images/kunafa-balls.webp',
        'images/iced-spanish-latte.svg' => 'images/iced-spanish-latte.webp',
        'images/molten-cake.svg' => 'images/molten-cake.webp',
        'images/musakhan-wrap.svg' => 'images/musakhan-wrap.webp',
        'images/fruit-freeze-mango.svg' => 'images/fruit-freeze-mango.webp',
        'images/fruit-freeze-strawberry.svg' => 'images/fruit-freeze-strawberry.webp',
        'images/iced-pistachio-latte.svg' => 'images/iced-pistachio-latte.webp',
        'images/iced-nutella-latte.svg' => 'images/iced-nutella-latte.webp',
        'images/fruit-freeze-mango-drink.svg' => 'images/fruit-freeze-mango-drink.webp',
    ];
    $total = 0;
    // تحديث كل الجداول التي تحمل مسار صورة افتراضية
    foreach (['menu_items', 'hero_slides', 'drink_slides', 'feature_bands'] as $table) {
        foreach ($map as $old => $new) {
            $total += \Illuminate\Support\Facades\DB::table($table)
                ->where('image_path', $old)->update(['image_path' => $new]);
        }
    }
    // شريحة مشروب فروت فريز مانجا تستخدم صورة الكوب الطويل الخاصة بقسم المشروبات
    $total += \Illuminate\Support\Facades\DB::table('drink_slides')
        ->where('title', 'فروت فريز مانجا')
        ->whereIn('image_path', ['images/fruit-freeze-mango.svg', 'images/fruit-freeze-mango.webp'])
        ->update(['image_path' => 'images/fruit-freeze-mango-drink.webp']);
    $this->info("تم تحديث {$total} مسار صورة إلى الصور الواقعية (WebP).");
})->purpose('تحديث مسارات الصور الافتراضية إلى WebP دون مسح قاعدة البيانات');


Artisan::command('cafe:create-admin', function () {
    if (! $this->input->isInteractive()) {
        $this->error('Run this command in an interactive terminal.');
        return 1;
    }
    $name = trim((string) $this->ask('Admin name'));
    $email = strtolower(trim((string) $this->ask('Admin email')));
    if ($name === '' || mb_strlen($name) > 255 || strlen($email) > 255 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid name and email address.');
        return 1;
    }
    if (\App\Models\User::where('email', $email)->exists()) {
        $this->error('This address already belongs to a user. No account was changed.');
        return 1;
    }
    $password = $this->secret('Admin password (12 or more characters)', false);
    $confirmation = $this->secret('Confirm the password', false);
    if (! is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72 || $password !== $confirmation) {
        $this->error('Use 12 or more characters, at most 72 bytes, and enter the same password twice.');
        return 1;
    }
    \App\Models\User::create([
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'is_admin' => true,
    ]);
    $this->info('Admin account created.');
    return 0;
})->purpose('Create a cafe administrator without a default password');
