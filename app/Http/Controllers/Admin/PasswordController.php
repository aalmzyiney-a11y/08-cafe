<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
// متحكم تغيير كلمة مرور المدير
class PasswordController extends Controller
{
    public function edit() { return view('admin.password'); }
    // التحقق من كلمة المرور الحالية ثم حفظ الجديدة
    public function update(Request $request)
    {
        $request->validate(['current_password'=>['required','current_password'],
            'password'=>['required','confirmed',Password::min(10)]]);
        $request->user()->update(['password'=>Hash::make($request->password)]);
        return back()->with('success','تم تغيير كلمة المرور.');
    }
}
