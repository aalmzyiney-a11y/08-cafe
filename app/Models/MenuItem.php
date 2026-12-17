<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج MenuItem: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class MenuItem extends Model
{
    protected $fillable=['category_id','name','slug','description','price','image_path','sort_order','is_active','is_featured'];
    protected $casts=['is_active'=>'boolean','is_featured'=>'boolean','price'=>'decimal:2'];
    // قسم الصنف
    public function category(){ return $this->belongsTo(Category::class); }
    // متغيرات الصنف: أحجام أو نكهات بأسعارها
    public function variants(){ return $this->hasMany(ItemVariant::class)->orderBy('sort_order'); }
    public function scopeActive($q){ return $q->where('is_active',true); }
    // السعر المعروض: سعر الصنف أو أول سعر متغير، وnull يعني «السعر غير مذكور»
    public function displayPrice(){ if($this->price!==null) return $this->price; $v=$this->variants->first(); return $v?->price; }
}
