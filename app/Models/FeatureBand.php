<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج FeatureBand: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class FeatureBand extends Model
{
    protected $fillable=['title','body','image_path','tone','sort_order','is_active'];
    protected $casts=['is_active'=>'boolean'];
    public function scopeActive($q){ return $q->where('is_active',true); }
}
