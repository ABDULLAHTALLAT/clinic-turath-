@php
    $wa = preg_replace('/\D/', '', $clinic['phone'] ?? '');
    if (strlen($wa) === 11 && str_starts_with($wa, '01')) $wa = '2'.$wa;
@endphp
<section id="tm-book" dir="rtl">
  <h2>احجز موعدك</h2>
  @if(session('booked'))<p>تم استلام طلبك، هنتواصل معاك للتأكيد.</p>@endif
  @if($errors->any())<p>{{ $errors->first() }}</p>@endif
  <form method="post" action="{{ isset($slug) ? route('site.book', $slug) : '#' }}" @unless(isset($slug)) onsubmit="alert('ده عرض تجريبي');return false" @endunless>@csrf
    <input name="name" placeholder="الاسم" required><input name="phone" type="tel" placeholder="رقم الموبايل" required>
    <input name="date" type="date" min="{{ now()->toDateString() }}" required><input name="time" type="time" required aria-label="الساعة"><input name="note" placeholder="سبب الزيارة (اختياري)">
    <button>تأكيد طلب الحجز</button>
  </form>
  @if($wa)<p><a href="https://wa.me/{{ $wa }}">راسلنا على واتساب</a> | <a href="tel:{{ $clinic['phone'] }}">اتصل بنا</a></p>@endif
  <p>{{ $clinic['address'] }}</p>
</section>
<div id="tm-copy" style="text-align:center;padding:14px;background:#1d2f4a;color:#fff;font:600 14px sans-serif">© {{ now()->year }} Turath Med. جميع الحقوق محفوظة | Made by Turath Med</div>
@if($wa)<a id="tm-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="واتساب">واتساب</a>@endif
<style>
#preloader,.preloader,#loading-area,.loader-wrapper,#loader,.page-loader{display:none!important}
body{overflow-x:hidden}
#tm-book{padding:56px 16px;background:#eef6f3;color:#1d2f4a;text-align:center;font-family:inherit}
#tm-book h2{color:var(--tm,#1d2f4a);margin:0 0 20px}
#tm-book form{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(min(240px,100%),1fr));max-width:720px;margin:0 auto 16px}
#tm-book input,#tm-book button{width:100%;box-sizing:border-box;height:48px;padding:0 14px;border:1px solid #b9cfc7;border-radius:8px;background:#fff;color:#1d2f4a;font:inherit}
#tm-book button{grid-column:1/-1;background:var(--tm,#1d2f4a);color:#fff;cursor:pointer}
#tm-wa{position:fixed;left:16px;bottom:16px;z-index:99999;background:#25d366;color:#fff;padding:12px 20px;border-radius:40px;font:700 15px sans-serif;box-shadow:0 6px 18px #0004}
</style>
