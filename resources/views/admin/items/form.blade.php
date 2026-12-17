@extends('admin.layout')
@section('content')
{{-- نموذج صنف مع متغيراته: أحجام أو نكهات بأسعارها --}}
<h1>{{ $row->exists ? 'تعديل صنف' : 'إضافة صنف' }}</h1>
<form class="card" method="post" enctype="multipart/form-data"
  action="{{ $row->exists ? route('admin.items.update', $row) : route('admin.items.store') }}">
  @csrf @if($row->exists) @method('PUT') @endif
  <label>القسم <select name="category_id" required>
    @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$row->category_id)==$cat->id)>{{ $cat->parent_id ? '— ' : '' }}{{ $cat->name }}</option>@endforeach
  </select></label>
  <label>اسم الصنف <input type="text" name="name" value="{{ old('name',$row->name) }}" required></label>
  <label>الرابط الثابت slug <input type="text" name="slug" value="{{ old('slug',$row->slug) }}" required></label>
  <label>الوصف <textarea name="description" rows="2">{{ old('description',$row->description) }}</textarea></label>
  <label>السعر (اتركه فارغًا ليعرض «السعر غير مذكور») <input type="number" step="0.01" min="0" name="price" value="{{ old('price',$row->price) }}"></label>
  <label>الصورة <input type="file" name="image" accept="image/*"></label>
  @if($row->image_path)<p>الحالية: {{ $row->image_path }}</p>@endif
  <label>ترتيب الظهور <input type="number" min="0" name="sort_order" value="{{ old('sort_order',$row->sort_order ?? 0) }}"></label>
  <fieldset><legend>المتغيرات (حجم / نكهة + سعر)</legend>
    <div id="variants">
    @forelse(old('variants', $row->variants ?? []) as $i => $variant)
      <div class="variant-row">
        <label>الاسم <input type="text" name="variants[{{ $i }}][name]" value="{{ is_array($variant) ? ($variant['name'] ?? '') : $variant->name }}"></label>
        <label>السعر <input type="number" step="0.01" min="0" name="variants[{{ $i }}][price]" value="{{ is_array($variant) ? ($variant['price'] ?? '') : $variant->price }}"></label>
        <button class="btn danger" type="button" onclick="this.parentElement.remove()">حذف</button>
      </div>
    @empty
      <div class="variant-row">
        <label>الاسم <input type="text" name="variants[0][name]"></label>
        <label>السعر <input type="number" step="0.01" min="0" name="variants[0][price]"></label>
        <button class="btn danger" type="button" onclick="this.parentElement.remove()">حذف</button>
      </div>
    @endforelse
    </div>
    <button class="btn light" type="button" id="addVariant">إضافة متغير</button>
  </fieldset>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$row->is_active ?? true))> مفعّل ويظهر في الموقع</label>
  <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$row->is_featured))> صنف مميز</label>
  <button class="btn" type="submit">حفظ الصنف</button>
</form>
<script>
// إضافة صف متغير جديد في النموذج
document.getElementById('addVariant').addEventListener('click',function(){
  const box=document.getElementById('variants'); const i=box.children.length;
  const row=document.createElement('div'); row.className='variant-row';
  row.innerHTML='<label>الاسم <input type="text" name="variants['+i+'][name]"></label>'+
    '<label>السعر <input type="number" step="0.01" min="0" name="variants['+i+'][price]"></label>'+
    '<button class="btn danger" type="button" onclick="this.parentElement.remove()">حذف</button>';
  box.appendChild(row);
});
</script>
@endsection
