<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج Category: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class Category extends Model
{
    protected $fillable=['parent_id','name','slug','description','sort_order','is_active'];
    protected $casts=['is_active'=>'boolean'];
    // القسم الأب إن كان هذا قسمًا فرعيًا
    public function parent(){ return $this->belongsTo(Category::class,'parent_id'); }
    // الأقسام الفرعية مرتبة كما تظهر في الموقع
    public function children(){ return $this->hasMany(Category::class,'parent_id')->orderBy('sort_order'); }
    // أصناف هذا القسم مرتبة
    public function items(){ return $this->hasMany(MenuItem::class)->orderBy('sort_order'); }
    // نطاق الأقسام المفعّلة فقط للعرض العام
    public function scopeActive($q){ return $q->where('is_active',true); }
}
