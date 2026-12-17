<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// متحكم دخول المدير: لا يوجد تسجيل عام، الدخول من الرابط الخاص فقط
class AuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLogin() { return view('admin.login'); }
    // التحقق من البريد وكلمة المرور وتجديد الجلسة
    public function login(Request $request)
    {
        $credentials = $request->validate(['email'=>['required','email'],'password'=>['required']]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        return back()->withErrors(['email'=>'بيانات الدخول غير صحيحة.'])->onlyInput('email');
    }
    // تسجيل الخروج وإبطال الجلسة
    public function logout(Request $request)
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
