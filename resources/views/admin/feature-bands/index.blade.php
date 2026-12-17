@extends('admin.layout')
@section('content')
{-- قائمة الأقسام المميزة مع تعديل وحذف بتأكيد --}
<h1>الأقسام المميزة</h1>
<p><a class="btn" href="{{ route('admin.feature-bands.create') }}">إضافة جديد</a></p>
<table><thead><tr><th>title</th><th>tone</th><th>sort_order</th><th>مفعّل</th><th>إجراءات</th></tr></thead><tbody>
@foreach($rows as $row)<tr><td>{{ $row->title }}</td><td>{{ $row->tone }}</td><td>{{ $row->sort_order }}</td><td>{{ $row->is_active ? 'نعم' : 'لا' }}</td>
<td><a class="btn light" href="{{ route('admin.feature-bands.edit', $row) }}">تعديل</a>
<form method="post" action="{{ route('admin.feature-bands.destroy', $row) }}" style="display:inline" onsubmit="return confirm('متأكد من الحذف؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></td></tr>
@endforeach</tbody></table>
@endsection
