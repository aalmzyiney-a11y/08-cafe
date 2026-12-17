@extends('admin.layout')
@section('content')
{-- نموذج شريحة هيرو: إضافة أو تعديل --}
<h1>{{ $row->exists ? 'تعديل' : 'إضافة' }} — شريحة هيرو</h1>
<form class="card" method="post" enctype="multipart/form-data"
  action="{{ $row->exists ? route('admin.hero-slides.update', $row) : route('admin.hero-slides.store') }}">
  @csrf @if($row->exists) @method('PUT') @endif
  <label>الصنف المرتبط (اختياري) <select name="menu_item_id"><option value="">— بدون ربط —</option>@foreach($items as $it)<option value="{{ $it->id }}" @selected(old('menu_item_id',$row->menu_item_id)==$it->id)>{{ $it->name }}</option>@endforeach</select></label><label>العنوان <input type="text" name="title" value="{{ old('title', $row->title) }}" required></label><label>العنوان الفرعي <input type="text" name="subtitle" value="{{ old('subtitle', $row->subtitle) }}" ></label><label>السعر <input type="number" name="price" value="{{ old('price', $row->price) }}" step="0.01" min="0"></label><label>لون الخلفية <input type="color" name="tone" value="{{ old('tone', $row->tone) }}" ></label><label>الصورة <input type="file" name="image" accept="image/*"></label>@if($row->image_path)<p>الحالية: {{ $row->image_path }}</p>@endif<label>ترتيب الظهور <input type="number" name="sort_order" value="{{ old('sort_order', $row->sort_order) }}" min="0"></label>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $row->is_active ?? true))> مفعّل ويظهر في الموقع</label>
  <button class="btn" type="submit">حفظ</button>
</form>
@endsection
