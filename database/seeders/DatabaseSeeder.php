<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
// البذرة الرئيسية: تشغّل بذرة الكافيه الكاملة
class DatabaseSeeder extends Seeder
{
    public function run(): void { $this->call(CafeSeeder::class); }
}
