<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, DrinkSlide, FeatureBand, HeroSlide, MenuItem};
// لوحة تحكم المدير: أعداد سريعة وروابط لكل قسم
class DashboardController extends Controller
{
    public function index()
    {
        $stats = ['الأقسام'=>Category::count(),'الأصناف'=>MenuItem::count(),'شرائح الهيرو'=>HeroSlide::count(),
                  'شرائح المشروبات'=>DrinkSlide::count(),'الأقسام المميزة'=>FeatureBand::count()];
        return view('admin.dashboard', compact('stats'));
    }
}
