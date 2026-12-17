<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\DrinkSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// متحكم إدارة DrinkSlide: عرض وإضافة وتعديل وحذف من لوحة الإدارة
class DrinkSlideController extends Controller
{
    // قائمة العناصر مرتبة
    public function index() { $rows = DrinkSlide::with('item')->orderBy('sort_order')->get(); return view('admin.drink-slides.index', compact('rows')); }
    // نموذج إضافة عنصر جديد
    public function create() { $row = new DrinkSlide(); $items = \App\Models\MenuItem::orderBy('name')->get(); return view('admin.drink-slides.form', compact('row', items)); }
    // حفظ عنصر جديد بعد التحقق ورفع الصورة إن وُجدت
    public function store(Request $request) {
        $data = $request->validate(['menu_item_id'=>['nullable','exists:menu_items,id'],'title'=>['required','string','max:120'],'price'=>['nullable','numeric','min:0'],'tone'=>['nullable','string','max:20'],'flavour_elements'=>['nullable','string','max:255'],'sort_order'=>['nullable','integer','min:0'], 'image'=>['nullable','image','max:4096']]);
        $data['is_active'] = $request->boolean('is_active');
        if ($path = $this->uploadImage($request)) $data['image_path'] = $path; unset($data['image']);
        DrinkSlide::create($data);
        return redirect()->route('admin.drink-slides.index')->with('success','تمت الإضافة بنجاح.');
    }
    // نموذج تعديل عنصر موجود
    public function edit(DrinkSlide $drinkSlide) { $row = $drinkSlide; $items = \App\Models\MenuItem::orderBy('name')->get(); return view('admin.drink-slides.form', compact('row', items)); }
    // حفظ التعديلات بعد التحقق
    public function update(Request $request, DrinkSlide $drinkSlide) {
        $data = $request->validate(['menu_item_id'=>['nullable','exists:menu_items,id'],'title'=>['required','string','max:120'],'price'=>['nullable','numeric','min:0'],'tone'=>['nullable','string','max:20'],'flavour_elements'=>['nullable','string','max:255'],'sort_order'=>['nullable','integer','min:0'], 'image'=>['nullable','image','max:4096']]);
        $data['is_active'] = $request->boolean('is_active');
        if ($path = $this->uploadImage($request)) $data['image_path'] = $path; unset($data['image']);
        $drinkSlide->update($data);
        return redirect()->route('admin.drink-slides.index')->with('success','تم الحفظ بنجاح.');
    }
    // حذف عنصر بعد تأكيد من الواجهة
    public function destroy(DrinkSlide $drinkSlide) {
        $drinkSlide->delete();
        return redirect()->route('admin.drink-slides.index')->with('success','تم الحذف.');
    }
    // رفع صورة إلى مجلد التخزين العام وإرجاع مسارها
    protected function uploadImage(Request $request, string $field='image'): ?string
    {
        if (! $request->hasFile($field)) return null;
        return $request->file($field)->store('uploads','public');
    }
}
