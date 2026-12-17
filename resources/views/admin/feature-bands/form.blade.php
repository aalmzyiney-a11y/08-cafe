@extends('admin.layout')
@section('content')
{-- نموذج قسم مميز: إضافة أو تعديل --}
<h1>{{ $row->exists ? 'تعديل' : 'إضافة' }} — قسم مميز</h1>
<form class="card" method="post" enctype="multipart/form-data"
  action="{{ $row->exists ? route('admin.feature-bands.update', $row) : route('admin.feature-bands.store') }}">
  @csrf @if($row->exists) @method('PUT') @endif
  <label>العنوان <input type="text" name="title" value="{{ old('title', $row->title) }}" required></label><label>النص <textarea name="body" rows="3">{{ old('body', $row->body) }}</textarea></label><label>اللون <select name="tone">@foreach(['beige'=>'بيج','white'=>'أبيض','cocoa'=>'كاكاو'] as $v=>$l)<option value="{{ $v }}" @selected(old('tone',$row->tone)==$v)>{{ $l }}</option>@endforeach</select></label><label>الصورة <input type="file" name="image" accept="image/*"></label>@if($row->image_path)<p>الحالية: {{ $row->image_path }}</p>@endif<label>ترتيب الظهور <input type="number" name="sort_order" value="{{ old('sort_order', $row->sort_order) }}" min="0"></label>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $row->is_active ?? true))> مفعّل ويظهر في الموقع</label>
  <button class="btn" type="submit">حفظ</button>
</form>
@endsection
