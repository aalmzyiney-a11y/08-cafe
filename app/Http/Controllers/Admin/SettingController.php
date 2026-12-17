<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
// متحكم إعدادات الموقع: نصوص وألوان وشعار وروابط
class SettingController extends Controller
{
    // عرض كل الإعدادات مجمعة
    public function index() { $settings = SiteSetting::orderBy('sort_order')->get()->groupBy('group_name'); return view('admin.settings.index', compact('settings')); }
    // حفظ الإعدادات ورفع الشعار إن وُجد
    public function update(Request $request)
    {
        $request->validate(['settings'=>['array'],'logo'=>['nullable','image','max:4096']]);
        foreach ($request->input('settings',[]) as $key => $value) {
            SiteSetting::where('key',$key)->update(['value'=>$value]);
        }
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('uploads','public');
            SiteSetting::where('key','logo_path')->update(['value'=>$path]);
        }
        return back()->with('success','تم حفظ الإعدادات.');
    }
}
