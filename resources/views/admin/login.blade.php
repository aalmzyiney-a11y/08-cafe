<!DOCTYPE html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>دخول إدارة زيرو إيت كافي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
<body><div class="login-wrap">
{{-- نموذج دخول المدير من الرابط الخاص --}}
<form class="card" method="post" action="{{ route('admin.login.attempt') }}">@csrf
  <h1><span class="brand-08">08</span> لوحة الإدارة</h1>
  @if($errors->any())<div class="errors"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  <label>البريد الإلكتروني <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
  <label>كلمة المرور <input type="password" name="password" required autocomplete="current-password"></label>
  <label class="check"><input type="checkbox" name="remember" value="1"> تذكّرني</label>
  <button class="btn" type="submit">تسجيل الدخول</button>
</form></div></body></html>
