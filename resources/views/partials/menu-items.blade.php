{{-- صفوف أصناف قسم واحد مع المتغيرات وزر الإضافة لاختياراتك --}}
<ul class="items">
@foreach($items as $item)
  <li class="item" data-search="{{ $item->name }} {{ $item->variants->pluck('name')->implode(' ') }}">
    @if($item->image_path)<img loading="lazy" src="{{ str_starts_with($item->image_path,'images/') ? asset($item->image_path) : asset('storage/'.$item->image_path) }}" alt="{{ $item->name }} — صورة توضيحية">@endif
    <div class="item-main"><span class="item-name">{{ $item->name }}</span>
      @if($item->description)<small>{{ $item->description }}</small>@endif
      @if($item->variants->count())
        <label class="variant-label">الحجم / النكهة
          <select data-variant-for="{{ $item->id }}">
            @foreach($item->variants as $variant)
              <option value="{{ $variant->name }}" data-price="{{ $variant->price }}">{{ $variant->name }} — {{ $variant->price !== null ? rtrim(rtrim(number_format($variant->price,2),'0'),'.') : 'السعر غير مذكور' }}</option>
            @endforeach
          </select></label>
      @endif
    </div>
    <span class="item-price">{{ $item->displayPrice() !== null ? rtrim(rtrim(number_format($item->displayPrice(),2),'0'),'.').' '.($settings['currency_symbol'] ?? '') : 'السعر غير مذكور' }}</span>
    <button type="button" class="add-btn" data-add data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->price }}">أضف</button>
  </li>
@endforeach
</ul>
