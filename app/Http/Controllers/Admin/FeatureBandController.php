<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\FeatureBand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// متحكم إدارة FeatureBand: عرض وإضافة وتعديل وحذف من لوحة الإدارة
class FeatureBandController extends Controller
{
    // قائمة العناصر مرتبة
    public function index() { $rows = FeatureBand::orderBy('sort_order')->get(); return view('admin.feature-bands.index', compact('rows')); }
    // نموذج إضافة عنصر جديد
    public function create() { $row = new FeatureBand();  return view('admin.feature-bands.form', compact('row')); }
    // حفظ عنصر جديد بعد التحقق ورفع الصورة إن وُجدت
    public function store(Request $request) {
        $data = $request->validate(['title'=>['required','string','max:160'],'body'=>['nullable','string'],'tone'=>['required','in:beige,white,cocoa'],'sort_order'=>['nullable','integer','min:0'], 'image'=>['nullable','image','max:4096']]);
        $data['is_active'] = $request->boolean('is_active');
        if ($path = $this->uploadImage($request)) $data['image_path'] = $path; unset($data['image']);
        FeatureBand::create($data);
        return redirect()->route('admin.feature-bands.index')->with('success','تمت الإضافة بنجاح.');
    }
    // نموذج تعديل عنصر موجود
    public function edit(FeatureBand $featureBand) { $row = $featureBand;  return view('admin.feature-bands.form', compact('row')); }
    // حفظ التعديلات بعد التحقق
    public function update(Request $request, FeatureBand $featureBand) {
        $data = $request->validate(['title'=>['required','string','max:160'],'body'=>['nullable','string'],'tone'=>['required','in:beige,white,cocoa'],'sort_order'=>['nullable','integer','min:0'], 'image'=>['nullable','image','max:4096']]);
        $data['is_active'] = $request->boolean('is_active');
        if ($path = $this->uploadImage($request)) $data['image_path'] = $path; unset($data['image']);
        $featureBand->update($data);
        return redirect()->route('admin.feature-bands.index')->with('success','تم الحفظ بنجاح.');
    }
    // حذف عنصر بعد تأكيد من الواجهة
    public function destroy(FeatureBand $featureBand) {
        $featureBand->delete();
        return redirect()->route('admin.feature-bands.index')->with('success','تم الحذف.');
    }
    // رفع صورة إلى مجلد التخزين العام وإرجاع مسارها
    protected function uploadImage(Request $request, string $field='image'): ?string
    {
        if (! $request->hasFile($field)) return null;
        return $request->file($field)->store('uploads','public');
    }
}
