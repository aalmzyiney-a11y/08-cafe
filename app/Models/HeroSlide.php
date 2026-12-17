<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج HeroSlide: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class HeroSlide extends Model
{
    protected $fillable=['menu_item_id','title','subtitle','price','image_path','tone','sort_order','is_active'];
    protected $casts=['is_active'=>'boolean','price'=>'decimal:2'];
    // الصنف المرتبط بالشريحة إن وُجد، وإلا تُستخدم العناوين اليدوية
    public function item(){ return $this->belongsTo(MenuItem::class,'menu_item_id'); }
    public function scopeActive($q){ return $q->where('is_active',true); }
}
