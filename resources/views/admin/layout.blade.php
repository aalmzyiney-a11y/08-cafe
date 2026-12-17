<!DOCTYPE html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>لوحة إدارة زيرو إيت كافي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
<body>
{{-- شريط لوحة الإدارة وروابط أقسامها --}}
<header class="admin-top">
  <a href="{{ route('admin.dashboard') }}" class="admin-brand"><span class="brand-08">08</span> لوحة الإدارة</a>
  <nav>
    <a href="{{ route('admin.categories.index') }}">الأقسام</a>
    <a href="{{ route('admin.items.index') }}">الأصناف</a>
    <a href="{{ route('admin.hero-slides.index') }}">الهيرو</a>
    <a href="{{ route('admin.drink-slides.index') }}">المشروبات</a>
    <a href="{{ route('admin.feature-bands.index') }}">الأقسام المميزة</a>
    <a href="{{ route('admin.settings.index') }}">إعدادات الموقع</a>
    <a href="{{ route('admin.password.edit') }}">كلمة المرور</a>
    <a href="{{ route('home') }}" target="_blank" rel="noopener">عرض الموقع</a>
  </nav>
  <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">تسجيل الخروج</button></form>
</header>
<main class="admin-main">
  @if(session('success'))<p class="flash">{{ session('success') }}</p>@endif
  @if($errors->any())<div class="errors"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
</body></html>
