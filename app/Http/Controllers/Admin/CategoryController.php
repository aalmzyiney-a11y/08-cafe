<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// متحكم إدارة Category: عرض وإضافة وتعديل وحذف من لوحة الإدارة
class CategoryController extends Controller
{
    // قائمة العناصر مرتبة
    public function index() { $rows = Category::orderBy('sort_order')->get(); return view('admin.categories.index', compact('rows')); }
    // نموذج إضافة عنصر جديد
    public function create() { $row = new Category(); $parents = \App\Models\Category::whereNull('parent_id')->orderBy('sort_order')->get(); return view('admin.categories.form', compact('row', parents)); }
    // حفظ عنصر جديد بعد التحقق ورفع الصورة إن وُجدت
    public function store(Request $request) {
        $data = $request->validate(['parent_id'=>['nullable','exists:categories,id'],'name'=>['required','string','max:120'],'slug'=>['required','string','max:120'],'description'=>['nullable','string','max:255'],'sort_order'=>['nullable','integer','min:0']]);
        $data['is_active'] = $request->boolean('is_active');
        
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success','تمت الإضافة بنجاح.');
    }
    // نموذج تعديل عنصر موجود
    public function edit(Category $category) { $row = $category; $parents = \App\Models\Category::whereNull('parent_id')->orderBy('sort_order')->get(); return view('admin.categories.form', compact('row', parents)); }
    // حفظ التعديلات بعد التحقق
    public function update(Request $request, Category $category) {
        $data = $request->validate(['parent_id'=>['nullable','exists:categories,id'],'name'=>['required','string','max:120'],'slug'=>['required','string','max:120'],'description'=>['nullable','string','max:255'],'sort_order'=>['nullable','integer','min:0']]);
        $data['is_active'] = $request->boolean('is_active');
        
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','تم الحفظ بنجاح.');
    }
    // حذف عنصر بعد تأكيد من الواجهة
    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success','تم الحذف.');
    }
    // رفع صورة إلى مجلد التخزين العام وإرجاع مسارها
    protected function uploadImage(Request $request, string $field='image'): ?string
    {
        if (! $request->hasFile($field)) return null;
        return $request->file($field)->store('uploads','public');
    }
}
