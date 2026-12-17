@extends('admin.layout')
@section('content')
{{-- أعداد سريعة لأقسام الموقع --}}
<h1>لوحة تحكم زيرو إيت كافي</h1>
<p>من هنا تغيّر كل شيء في الموقع: الأقسام والأصناف والأسعار والشرائح والنصوص والألوان والشعار.</p>
<div class="stats">@foreach($stats as $label => $count)<div class="stat"><b>{{ $count }}</b>{{ $label }}</div>@endforeach</div>
@endsection
