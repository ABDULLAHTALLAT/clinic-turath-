@php
    $phone = setting('clinic_phone', $clinic['phone'] ?? null);
    $wa = preg_replace('/\D/', '', (string) setting('clinic_whatsapp', $clinic['phone'] ?? ''));
    if (strlen($wa) === 11 && str_starts_with($wa, '01')) $wa = '2'.$wa;
    $services = ['كشف', 'استشارة', ...(config('demos.specialties.'.setting('clinic_specialty'))['services'] ?? [])];
    $social = array_filter([
        'واتساب' => $wa ? ['https://wa.me/'.$wa, '#25d366', '✆'] : null,
        'اتصال' => $phone ? ['tel:'.$phone, '#1d2f4a', '📞'] : null,
        'فيسبوك' => setting('facebook') ? [setting('facebook'), '#1877f2', 'f'] : null,
        'انستجرام' => setting('instagram') ? [setting('instagram'), '#d6336c', '◎'] : null,
        'تيك توك' => setting('tiktok') ? [setting('tiktok'), '#111', '♪'] : null,
    ]);
@endphp
<section id="tm-book" dir="rtl">
  <h2>احجز موعدك في ٣ خطوات</h2>
  <button type="button" class="tm-main" data-tm-open>احجز الآن</button>
  <p>{{ $clinic['address'] }}</p>
</section>
<dialog id="tm-modal" dir="rtl">
  <button type="button" class="tm-x" aria-label="إغلاق">✕</button>
  @if(session('booked'))
    <div class="tm-done"><b>✓</b><h3>تم استلام طلب الحجز</h3><p>هنتواصل معاك للتأكيد.</p></div>
  @else
    <ol class="tm-steps"><li>الموعد</li><li>بياناتك</li><li>التأكيد</li></ol>
    @if($errors->any())<p class="tm-err">{{ $errors->first() }}</p>@endif
    <form method="post" action="{{ isset($slug) ? route('site.book', $slug) : '#' }}" data-demo="{{ isset($slug) ? 0 : 1 }}">@csrf
      <fieldset><label>الخدمة<select name="service">@foreach($services as $s)<option>{{ $s }}</option>@endforeach</select></label>
        <label>اليوم<input name="date" type="date" min="{{ now()->toDateString() }}" value="{{ old('date') }}" required></label>
        <label>الساعة<input name="time" type="time" value="{{ old('time') }}" required></label></fieldset>
      <fieldset><label>الاسم<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
        <label>رقم الواتساب<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required></label>
        <label>البريد الإلكتروني<input name="email" type="email" value="{{ old('email') }}" autocomplete="email"></label>
        <label>ملاحظات<input name="note" value="{{ old('note') }}"></label></fieldset>
      <fieldset><dl id="tm-sum"></dl></fieldset>
      <div class="tm-nav"><button type="button" data-back>السابق</button><button type="button" data-next class="tm-main">التالي</button><button type="submit" class="tm-main">تأكيد الحجز</button></div>
    </form>
  @endif
</dialog>
<div id="tm-social">@foreach($social as $label => [$url, $color, $icon])<a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}" style="background:{{ $color }}">{{ $icon }}</a>@endforeach<button type="button" data-tm-open>احجز</button></div>
<div id="tm-copy">© {{ now()->year }} Turath Med. جميع الحقوق محفوظة | Made by Turath Med</div>
<script>
(() => {
  const d = document.getElementById('tm-modal'), f = d.querySelector('form');
  const open = () => d.open || d.showModal();
  document.addEventListener('click', e => {
    if (e.target.closest('[data-tm-open], a[href="#tm-book"]')) { e.preventDefault(); e.stopPropagation(); open(); }
    if (e.target.closest('.tm-x')) d.close();
  }, true);
  if (@js((bool) session('booked') || $errors->any())) open();
  if (!f) return;
  const steps = [...f.querySelectorAll('fieldset')], tabs = [...d.querySelectorAll('.tm-steps li')];
  const back = f.querySelector('[data-back]'), next = f.querySelector('[data-next]'), send = f.querySelector('[type=submit]');
  let n = 0;
  const valid = () => [...steps[n].querySelectorAll('input,select')].every(i => i.reportValidity());
  const show = () => {
    steps.forEach((s, i) => s.hidden = i !== n);
    tabs.forEach((t, i) => t.classList.toggle('on', i <= n));
    back.hidden = n === 0; next.hidden = n === 2; send.hidden = n !== 2;
    if (n === 2) {
      const sum = document.getElementById('tm-sum'); sum.replaceChildren();
      [['الخدمة','service'],['اليوم','date'],['الساعة','time'],['الاسم','name'],['الواتساب','phone'],['البريد','email']].forEach(([label, key]) => {
        const dt = document.createElement('dt'), dd = document.createElement('dd');
        dt.textContent = label; dd.textContent = f.elements[key].value || '—'; sum.append(dt, dd);
      });
    }
  };
  next.onclick = () => { if (valid()) { n++; show(); } };
  back.onclick = () => { n--; show(); };
  f.addEventListener('keydown', e => { if (e.key === 'Enter' && n < 2) { e.preventDefault(); next.click(); } });
  f.addEventListener('submit', e => { if (f.dataset.demo === '1') { e.preventDefault(); alert('ده عرض تجريبي'); } });
  show();
})();
</script>
<style>
body{overflow-x:hidden}#preloader,.preloader,#loading-area,.loader-wrapper,#loader,.page-loader{display:none!important}
#tm-book{padding:56px 16px;background:#eef6f3;color:#1d2f4a;text-align:center;font-family:inherit}
#tm-book h2{color:var(--tm,#1d2f4a);margin:0 0 20px}
#tm-book .tm-main,#tm-modal .tm-main{background:var(--tm,#1d2f4a);color:#fff;border:0;border-radius:40px;padding:12px 34px;font:700 16px inherit;cursor:pointer}
#tm-modal{margin:auto;width:min(460px,94vw);border:0;border-radius:24px;padding:28px;color:#1d2f4a;background:#fff;box-shadow:0 30px 80px #0005;font-family:Cairo,Tahoma,sans-serif;text-align:right}
#tm-modal::backdrop{background:#0b1626aa;backdrop-filter:blur(4px)}
#tm-modal .tm-x{position:absolute;left:14px;top:12px;border:0;background:none;font-size:18px;cursor:pointer}
#tm-modal .tm-steps{display:flex;gap:8px;list-style:none;padding:0;margin:22px 0 18px}
#tm-modal .tm-steps li{flex:1;border-top:5px solid #dde7e4;padding-top:6px;text-align:center;font-size:13px}
#tm-modal .tm-steps li.on{border-color:var(--tm,#74b9a0);font-weight:700}
#tm-modal fieldset{border:0;padding:0;margin:0}#tm-modal label{display:block;margin-bottom:10px;font-size:14px}
#tm-modal input,#tm-modal select{display:block;width:100%;height:46px;box-sizing:border-box;border:1px solid #cddcd6;border-radius:12px;padding:0 12px;background:#fff;color:#1d2f4a;font:inherit}
#tm-modal dl{display:grid;grid-template-columns:auto 1fr;gap:8px 16px;background:#f5faf8;border-radius:14px;padding:16px}#tm-modal dt{font-weight:700}#tm-modal dd{margin:0}
#tm-modal .tm-nav{display:flex;justify-content:space-between;gap:10px;margin-top:14px}#tm-modal [data-back]{border:0;background:none;cursor:pointer}
#tm-modal [hidden]{display:none!important}.tm-done{text-align:center}.tm-done b{font-size:56px;color:#25a56a}.tm-err{color:#b00020}
#tm-social{position:fixed;left:14px;bottom:14px;z-index:99999;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#tm-social a,#tm-social button{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;color:#fff;border:0;font:700 18px sans-serif;text-decoration:none;box-shadow:0 6px 18px #0004;cursor:pointer}
#tm-social button{width:auto;padding:0 20px;border-radius:40px;background:var(--tm,#74b9a0);font-size:15px}
#tm-copy{text-align:center;padding:14px 14px 76px;background:#1d2f4a;color:#fff;font:600 14px sans-serif}
</style>
