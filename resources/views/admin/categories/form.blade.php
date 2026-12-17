@extends('admin.layout')
@section('content')
{-- نموذج قسم: إضافة أو تعديل --}
<h1>{{ $row->exists ? 'تعديل' : 'إضافة' }} — قسم</h1>
<form class="card" method="post" enctype="multipart/form-data"
  action="{{ $row->exists ? route('admin.categories.update', $row) : route('admin.categories.store') }}">
  @csrf @if($row->exists) @method('PUT') @endif
  <label>القسم الرئيسي (اتركه فارغًا لقسم رئيسي) <select name="parent_id"><option value="">— قسم رئيسي —</option>@foreach($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id',$row->parent_id)==$p->id)>{{ $p->name }}</option>@endforeach</select></label><label>الاسم <input type="text" name="name" value="{{ old('name', $row->name) }}" required></label><label>الرابط الثابت slug <input type="text" name="slug" value="{{ old('slug', $row->slug) }}" required></label><label>الوصف <input type="text" name="description" value="{{ old('description', $row->description) }}" ></label><label>ترتيب الظهور <input type="number" name="sort_order" value="{{ old('sort_order', $row->sort_order) }}" min="0"></label>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $row->is_active ?? true))> مفعّل ويظهر في الموقع</label>
  <button class="btn" type="submit">حفظ</button>
</form>
@endsection
