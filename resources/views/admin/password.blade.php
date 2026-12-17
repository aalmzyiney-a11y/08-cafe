@extends('admin.layout')
@section('content')
{{-- تغيير كلمة مرور المدير --}}
<h1>تغيير كلمة المرور</h1>
<form class="card" method="post" action="{{ route('admin.password.update') }}">@csrf @method('PUT')
  <label>كلمة المرور الحالية <input type="password" name="current_password" required autocomplete="current-password"></label>
  <label>كلمة المرور الجديدة (10 أحرف على الأقل) <input type="password" name="password" required autocomplete="new-password"></label>
  <label>تأكيد كلمة المرور الجديدة <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
  <button class="btn" type="submit">تغيير كلمة المرور</button>
</form>
@endsection
