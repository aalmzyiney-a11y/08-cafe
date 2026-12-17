<?php
namespace App\Http\Controllers;
use App\Models\{Category, DrinkSlide, FeatureBand, HeroSlide, SiteSetting};
// متحكم الصفحة العامة: يجمع كل بيانات الموقع من قاعدة البيانات فقط
class HomeController extends Controller
{
    public function index()
    {
        // إعدادات الموقع (نصوص وألوان) وشرائح الهيرو والمشروبات والأقسام المميزة
        $settings = SiteSetting::allValues();
        $heroSlides = HeroSlide::active()->with('item')->orderBy('sort_order')->get();
        $drinkSlides = DrinkSlide::active()->with('item')->orderBy('sort_order')->get();
        $bands = FeatureBand::active()->orderBy('sort_order')->get();
        // الأقسام الرئيسية مع أقسامها الفرعية وأصنافها ومتغيراتها
        $categories = Category::active()->whereNull('parent_id')
            ->with(['children'=>fn($q)=>$q->where('is_active',true),
                    'children.items'=>fn($q)=>$q->where('is_active',true)->with('variants'),
                    'items'=>fn($q)=>$q->where('is_active',true)->with('variants')])
            ->orderBy('sort_order')->get();
        return view('home', compact('settings','heroSlides','drinkSlides','bands','categories'));
    }
}
