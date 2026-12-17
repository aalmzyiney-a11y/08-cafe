<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
// نموذج SiteSetting: يمثل جدولًا في قاعدة بيانات زيرو إيت كافي
class SiteSetting extends Model
{
    protected $fillable=['key','value','label','type','group_name','sort_order'];
    // قراءة إعداد واحد مع قيمة افتراضية
    public static function getValue(string $key,$default=null){ $row=static::where('key',$key)->first(); return $row?->value ?? $default; }
    // كل الإعدادات كمصفوفة مفتاح => قيمة لتمريرها للواجهة
    public static function allValues(): array { return static::orderBy('sort_order')->pluck('value','key')->all(); }
}
