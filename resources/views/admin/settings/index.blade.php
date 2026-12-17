@extends('admin.layout')
@section('content')
{{-- إعدادات الموقع: كل النصوص والألوان والشعار --}}
<h1>إعدادات الموقع</h1>
<form class="card" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')
  @foreach($settings as $group => $rows)
    <h2>{{ $group }}</h2>
    @foreach($rows as $setting)
      @if($setting->type === 'image')
        <label>{{ $setting->label }} <input type="file" name="logo" accept="image/*"></label>
        @if($setting->value)<p>الحالي: {{ $setting->value }}</p>@endif
      @elseif($setting->type === 'textarea')
        <label>{{ $setting->label }} <textarea name="settings[{{ $setting->key }}]" rows="3">{{ old('settings.'.$setting->key, $setting->value) }}</textarea></label>
      @elseif($setting->type === 'color')
        <label>{{ $setting->label }} <input type="color" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value ?: '#542D20') }}"></label>
      @else
        <label>{{ $setting->label }} <input type="{{ $setting->type === 'url' ? 'url' : 'text' }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}"></label>
      @endif
    @endforeach
  @endforeach
  <button class="btn" type="submit">حفظ الإعدادات</button>
</form>
@endsection
