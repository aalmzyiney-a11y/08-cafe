<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, MenuItem};
use Illuminate\Http\Request;
// متحكم إدارة أصناف المنيو ومتغيراتها (أحجام ونكهات)
class MenuItemController extends Controller
{
    // قائمة الأصناف مع أقسامها وبحث بالاسم
    public function index(Request $request)
    {
        $rows = MenuItem::with('category','variants')
            ->when($request->q, fn($q)=>$q->where('name','like','%'.$request->q.'%'))
            ->orderBy('category_id')->orderBy('sort_order')->paginate(30)->withQueryString();
        return view('admin.items.index', compact('rows'));
    }
    // نموذج إضافة صنف
    public function create() { $row = new MenuItem(); $categories = Category::orderBy('sort_order')->get(); return view('admin.items.form', compact('row','categories')); }
    // حفظ صنف جديد مع متغيراته وصورته
    public function store(Request $request)
    {
        $data = $this->validateItem($request);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('uploads','public');
        $item = MenuItem::create($data);
        $this->syncVariants($request, $item);
        return redirect()->route('admin.items.index')->with('success','تمت إضافة الصنف.');
    }
    // نموذج تعديل صنف
    public function edit(MenuItem $item) { $row = $item->load('variants'); $categories = Category::orderBy('sort_order')->get(); return view('admin.items.form', compact('row','categories')); }
    // حفظ تعديلات الصنف ومتغيراته
    public function update(Request $request, MenuItem $item)
    {
        $data = $this->validateItem($request);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('uploads','public');
        $item->update($data);
        $this->syncVariants($request, $item);
        return redirect()->route('admin.items.index')->with('success','تم حفظ الصنف.');
    }
    // حذف صنف ومتغيراته
    public function destroy(MenuItem $item) { $item->delete(); return redirect()->route('admin.items.index')->with('success','تم حذف الصنف.'); }
    // قواعد التحقق المشتركة للصنف
    protected function validateItem(Request $request): array
    {
        $data = $request->validate([
            'category_id'=>['required','exists:categories,id'],'name'=>['required','string','max:160'],
            'slug'=>['required','string','max:160'],'description'=>['nullable','string'],
            'price'=>['nullable','numeric','min:0'],'sort_order'=>['nullable','integer','min:0'],
            'image'=>['nullable','image','max:4096'],
            'variants'=>['nullable','array'],'variants.*.name'=>['nullable','string','max:80'],
            'variants.*.price'=>['nullable','numeric','min:0'],
        ]);
        unset($data['image'], $data['variants']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        return $data;
    }
    // مزامنة المتغيرات: حذف القديم وإدخال ما في النموذج
    protected function syncVariants(Request $request, MenuItem $item): void
    {
        $item->variants()->delete();
        foreach (array_values($request->input('variants',[])) as $i => $variant) {
            if (empty($variant['name'])) continue;
            $item->variants()->create(['name'=>$variant['name'],'price'=>$variant['price'] ?? null,'sort_order'=>$i+1]);
        }
    }
}
