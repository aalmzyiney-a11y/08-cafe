-- تحديث مسارات الصور الافتراضية من رسومات SVG إلى صور واقعية WebP
-- لمن ثبّت النسخة الأولى: استورد هذا الملف من phpMyAdmin (تبويب Import)
-- أو شغّل بدلًا منه: php artisan cafe:update-images
-- لا يحذف هذا الملف أي بيانات، وآمن للتشغيل أكثر من مرة.

UPDATE menu_items    SET image_path = REPLACE(image_path, '.svg', '.webp') WHERE image_path LIKE 'images/%.svg';
UPDATE hero_slides   SET image_path = REPLACE(image_path, '.svg', '.webp') WHERE image_path LIKE 'images/%.svg';
UPDATE drink_slides  SET image_path = REPLACE(image_path, '.svg', '.webp') WHERE image_path LIKE 'images/%.svg';
UPDATE feature_bands SET image_path = REPLACE(image_path, '.svg', '.webp') WHERE image_path LIKE 'images/%.svg';

-- شريحة مشروب فروت فريز مانجا: صورة الكوب الطويل الخاصة بقسم المشروبات
UPDATE drink_slides SET image_path = 'images/fruit-freeze-mango-drink.webp'
WHERE title = 'فروت فريز مانجا'
  AND image_path IN ('images/fruit-freeze-mango.svg', 'images/fruit-freeze-mango.webp');
