<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج ItemVariant: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class ItemVariant extends Model
{
    protected $fillable=['menu_item_id','name','price','sort_order','is_active'];
    protected $casts=['is_active'=>'boolean','price'=>'decimal:2'];
    public function item(){ return $this->belongsTo(MenuItem::class,'menu_item_id'); }
}
