<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// هجرة إنشاء جداول الكافيه: أقسام، أصناف، متغيرات، شرائح، أقسام مميزة، إعدادات
return new class extends Migration
{
    public function up(): void
    {
        // صلاحية المدير على جدول المستخدمين الموجود
        if (! Schema::hasColumn('users','is_admin')) {
            Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        }
        // الأقسام مع إمكانية قسم فرعي داخل قسم رئيسي
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->foreignId('parent_id')->nullable()->constrained('categories')->cascadeOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->string('description')->nullable();
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        // أصناف المنيو، والسعر قابل للفراغ ليعرض «السعر غير مذكور»
        Schema::create('menu_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('slug'); $t->text('description')->nullable();
            $t->decimal('price',8,2)->nullable(); $t->string('image_path')->nullable();
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true);
            $t->boolean('is_featured')->default(false); $t->timestamps();
            $t->unique(['category_id','slug']);
        });
        // متغيرات الصنف: حجم أو نكهة، ولكل متغير سعره
        Schema::create('item_variants', function (Blueprint $t) {
            $t->id(); $t->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->decimal('price',8,2)->nullable();
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        // شرائح الهيرو القوسي، مرتبطة بصنف أو بعنوان يدوي
        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id(); $t->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title'); $t->string('subtitle')->nullable(); $t->decimal('price',8,2)->nullable();
            $t->string('image_path')->nullable(); $t->string('tone',20)->default('#F5E7D4');
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        // شرائح قسم المشروبات القابل للسحب مع عناصر النكهة العائمة
        Schema::create('drink_slides', function (Blueprint $t) {
            $t->id(); $t->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title'); $t->decimal('price',8,2)->nullable(); $t->string('image_path')->nullable();
            $t->string('tone',20)->default('#E9D1AE'); $t->string('flavour_elements')->nullable();
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        // الأقسام المميزة أسفل الهيرو
        Schema::create('feature_bands', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->text('body')->nullable(); $t->string('image_path')->nullable();
            $t->string('tone',20)->default('beige'); $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true); $t->timestamps();
        });
        // إعدادات الموقع مفتاح/قيمة: نصوص وألوان وشعار وروابط
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->string('label');
            $t->string('type')->default('text'); $t->string('group_name')->default('عام');
            $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
    }
    public function down(): void
    {
        // حذف الجداول بترتيب عكسي عند التراجع
        Schema::dropIfExists('site_settings'); Schema::dropIfExists('feature_bands');
        Schema::dropIfExists('drink_slides'); Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('item_variants'); Schema::dropIfExists('menu_items'); Schema::dropIfExists('categories');
        if (Schema::hasColumn('users','is_admin')) Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
