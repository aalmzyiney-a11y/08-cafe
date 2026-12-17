<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج DrinkSlide: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class DrinkSlide extends Model
{
    protected $fillable=['menu_item_id','title','price','image_path','tone','flavour_elements','sort_order','is_active'];
    protected $casts=['is_active'=>'boolean','price'=>'decimal:2'];
    public function item(){ return $this->belongsTo(MenuItem::class,'menu_item_id'); }
    public function scopeActive($q){ return $q->where('is_active',true); }
    // عناصر النكهة العائمة مفصولة بفاصلة في قاعدة البيانات
    public function elements(){ return array_values(array_filter(array_map('trim',explode(',',(string)$this->flavour_elements)))); }
}
