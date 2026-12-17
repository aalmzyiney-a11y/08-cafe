<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $settings['brand_name_ar'] ?? 'زيرو إيت كافي' }} — المنيو الشتوي</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<style>:root{--espresso:{{ $settings['color_espresso'] ?? '#2B1812' }};--cocoa:{{ $settings['color_cocoa'] ?? '#542D20' }};--caramel:{{ $settings['color_caramel'] ?? '#87442D' }};--beige:{{ $settings['color_beige'] ?? '#E9D1AE' }};--cream:{{ $settings['color_cream'] ?? '#F5E7D4' }};--warm:{{ $settings['color_warm_white'] ?? '#FFFDF8' }}}</style>
@if($heroSlides->first()?->image_path)<link rel="preload" as="image" href="{{ asset($heroSlides->first()->image_path) }}">@endif
</head>
<body>
{{-- ترويسة الموقع: الشعار وروابط الأقسام --}}
<header class="topbar">
  <a class="brand" href="#top" aria-label="{{ $settings['brand_name_ar'] ?? '' }}">
    @if(!empty($settings['logo_path']))<img src="{{ asset('storage/'.$settings['logo_path']) }}" alt="شعار زيرو إيت كافي">@else<span class="brand-08">08</span>@endif
    <span>{{ $settings['brand_name_ar'] ?? 'زيرو إيت كافي' }}<small>{{ $settings['tagline'] ?? '' }}</small></span>
  </a>
  <nav aria-label="أقسام الموقع"><a href="#drinks">المشروبات</a><a href="#menu">المنيو</a>
  @if(!empty($settings['instagram_url']))<a href="{{ $settings['instagram_url'] }}" rel="noopener">إنستغرام</a>@endif</nav>
  <button class="cart-btn" id="openPicker" type="button">اختياراتك <span id="cartCount">0</span></button>
</header>

{{-- الهيرو القوسي: طبقات ثابتة تتحرك على القوس مع مسح دائري للون التالي --}}
<section class="hero" id="top" data-hero tabindex="0" aria-label="أصناف مميزة">
  <div class="hero-wipe" aria-hidden="true"></div>
  <p class="hero-kicker">{{ $settings['hero_kicker'] ?? '' }}</p>
  <div class="headline-mask" aria-live="polite"><h1 class="hero-title" data-hero-title></h1></div>
  <svg class="orbit" viewBox="0 0 1000 420" aria-hidden="true"><path d="M60 390 Q500 -60 940 390" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="3 9"/></svg>
  <div class="arc-stage">
    @foreach($heroSlides as $i => $slide)
      <figure class="arc-item" data-hero-item data-index="{{ $i }}" data-title="{{ $slide->title }}"
        data-price="{{ $slide->price !== null ? rtrim(rtrim(number_format($slide->price,2),'0'),'.') : 'السعر غير مذكور' }}"
        data-tone="{{ $slide->tone }}" data-item-id="{{ $slide->menu_item_id }}">
        @if($slide->image_path)<img src="{{ str_starts_with($slide->image_path,'images/') ? asset($slide->image_path) : asset('storage/'.$slide->image_path) }}" alt="{{ $slide->title }} — صورة توضيحية" @if($i>0) loading="lazy" @else fetchpriority="high" @endif>@endif
        <figcaption>صورة توضيحية</figcaption>
      </figure>
    @endforeach
  </div>
  <div class="hero-meta"><span class="hero-price" data-hero-price></span>
    <a class="cta" href="#menu">{{ $settings['hero_cta'] ?? 'تصفح المنيو' }}</a></div>
  <div class="hero-controls">
    <button type="button" data-hero-prev aria-label="السابق">‹</button>
    <div class="dots" role="tablist" aria-label="شرائح الهيرو">
      @foreach($heroSlides as $i => $slide)<button type="button" data-hero-dot="{{ $i }}" aria-label="{{ $slide->title }}"></button>@endforeach
    </div>
    <button type="button" data-hero-next aria-label="التالي">›</button>
    <button type="button" data-hero-pause aria-label="إيقاف التشغيل التلقائي">إيقاف</button>
  </div>
  <div class="drip" aria-hidden="true"></div>
</section>

{{-- مقدمة قصيرة من إعدادات الموقع --}}
<section class="intro reveal"><h2>{{ $settings['intro_title'] ?? '' }}</h2><p>{{ $settings['intro_body'] ?? '' }}</p></section>

{{-- الأقسام المميزة المتناوبة الألوان --}}
@foreach($bands as $band)
<section class="band band-{{ $band->tone }} reveal">
  <div class="band-text"><h2>{{ $band->title }}</h2><p>{{ $band->body }}</p><a href="#menu">شوف المنيو</a></div>
  @if($band->image_path)<figure><img loading="lazy" src="{{ str_starts_with($band->image_path,'images/') ? asset($band->image_path) : asset('storage/'.$band->image_path) }}" alt="{{ $band->title }} — صورة توضيحية"><figcaption>صورة توضيحية</figcaption></figure>@endif
</section>
@endforeach

{{-- قسم المشروبات القابل للسحب في الاتجاهين --}}
<section class="drinks" id="drinks" data-drinks tabindex="0" aria-label="قسم المشروبات">
  <h2>{{ $settings['drinks_title'] ?? 'المشروبات' }}</h2>
  <div class="drink-stage">
    @foreach($drinkSlides as $i => $slide)
    <article class="drink-slide" data-drink data-index="{{ $i }}" data-tone="{{ $slide->tone }}">
      <div class="floaters" aria-hidden="true">@foreach($slide->elements() as $el)<span>{{ $el }}</span>@endforeach</div>
      @if($slide->image_path)<img loading="lazy" src="{{ str_starts_with($slide->image_path,'images/') ? asset($slide->image_path) : asset('storage/'.$slide->image_path) }}" alt="{{ $slide->title }} — صورة توضيحية">@endif
      <h3>{{ $slide->title }}</h3>
      <p class="price">{{ $slide->price !== null ? rtrim(rtrim(number_format($slide->price,2),'0'),'.').' '.($settings['currency_symbol'] ?? '') : 'السعر غير مذكور' }}</p>
      <small>صورة توضيحية</small>
    </article>
    @endforeach
  </div>
  <div class="drink-controls">
    <button type="button" data-drink-prev aria-label="المشروب السابق">‹</button>
    <div class="selectors">@foreach($drinkSlides as $i => $slide)<button type="button" data-drink-dot="{{ $i }}">{{ $slide->title }}</button>@endforeach</div>
    <button type="button" data-drink-next aria-label="المشروب التالي">›</button>
  </div>
</section>

{{-- المنيو الكامل مع بحث عربي وروابط أقسام --}}
<main class="menu" id="menu">
  <h2>{{ $settings['menu_title'] ?? 'المنيو الكامل' }}</h2>
  <label class="search">ابحث في المنيو <input type="search" id="menuSearch" placeholder="مثال: كنافة، لاتيه، مسخن" autocomplete="off"></label>
  <nav class="anchors" aria-label="أقسام المنيو">
    @foreach($categories as $category)<a href="#cat-{{ $category->slug }}">{{ $category->name }}</a>@endforeach
  </nav>
  <p id="noResults" hidden>لا توجد نتائج مطابقة لبحثك.</p>
  @foreach($categories as $category)
  <section class="cat" id="cat-{{ $category->slug }}">
    <h3>{{ $category->name }}</h3>
    @if($category->description)<p class="cat-desc">{{ $category->description }}</p>@endif
    @include('partials.menu-items', ['items' => $category->items, 'settings' => $settings])
    @foreach($category->children as $child)
      <h4>{{ $child->name }}</h4>
      @include('partials.menu-items', ['items' => $child->items, 'settings' => $settings])
    @endforeach
  </section>
  @endforeach
</main>

{{-- لوحة اختياراتك المحلية: كميات ومجموع فرعي دون طلب إلكتروني --}}
<aside class="picker" id="picker" aria-label="اختياراتك" hidden>
  <div class="picker-head"><h2>اختياراتك</h2><button type="button" id="closePicker" aria-label="إغلاق">×</button></div>
  <div id="pickerItems"><p>لسا ما اخترت شي. أضف من المنيو.</p></div>
  <p class="subtotal">المجموع الفرعي: <strong id="subtotal">0</strong> {{ $settings['currency_symbol'] ?? '' }}</p>
  <p class="picker-note">الأصناف دون سعر مذكور لا تدخل في المجموع. هذه قائمة محلية فقط، ليست طلبًا إلكترونيًا.</p>
</aside>

<footer class="footer"><div class="brand-08 big">08</div><p>{{ $settings['footer_text'] ?? '' }}</p><p>{{ $settings['tagline'] ?? '' }}</p></footer>
<script src="{{ asset('js/site.js') }}" defer></script>
</body></html>
