@extends('admin.layout')
@section('content')
{{-- قائمة الأصناف مع بحث بالاسم --}}
<h1>أصناف المنيو</h1>
<form method="get" style="display:flex;gap:.6rem;margin-bottom:1rem">
  <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث باسم الصنف">
  <button class="btn" type="submit">بحث</button>
  <a class="btn light" href="{{ route('admin.items.create') }}">إضافة صنف</a>
</form>
<table><thead><tr><th>الصنف</th><th>القسم</th><th>السعر</th><th>المتغيرات</th><th>مفعّل</th><th>إجراءات</th></tr></thead><tbody>
@foreach($rows as $row)<tr>
  <td>{{ $row->name }}</td><td>{{ $row->category?->name }}</td>
  <td>{{ $row->displayPrice() !== null ? rtrim(rtrim(number_format($row->displayPrice(),2),'0'),'.') : 'السعر غير مذكور' }}</td>
  <td>{{ $row->variants->pluck('name')->implode('، ') }}</td><td>{{ $row->is_active ? 'نعم' : 'لا' }}</td>
  <td><a class="btn light" href="{{ route('admin.items.edit', $row) }}">تعديل</a>
  <form method="post" action="{{ route('admin.items.destroy', $row) }}" style="display:inline" onsubmit="return confirm('متأكد من حذف الصنف؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></td>
</tr>@endforeach</tbody></table>
{{ $rows->links() }}
@endsection
