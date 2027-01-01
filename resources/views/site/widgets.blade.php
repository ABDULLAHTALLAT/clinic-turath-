@php
    $phone = setting('clinic_phone', $clinic['phone'] ?? null);
    $wa = wa_number(setting('clinic_whatsapp', $clinic['phone'] ?? ''));
    $bk = \App\Support\Booking::config();
    $services = $bk['services'] ?: ['كشف', 'استشارة', ...(config('demos.specialties.'.setting('clinic_specialty'))['services'] ?? [])];
    $show = fn ($k) => ($bk['fields'][$k] ?? 'optional') !== 'hidden';
    $req = fn ($k) => ($bk['fields'][$k] ?? '') === 'required' ? 'required' : '';
    $queue = $bk['mode'] === 'queue';
    $done = session('booked');
    $bookWa = wa_number(setting('clinic_whatsapp', $clinic['phone'] ?? ''));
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
  @if($done)
    <div class="tm-done"><b>✓</b><h3>تم استلام طلب الحجز</h3>
      @if(is_array($done))
        <p>يوم <span dir="ltr">{{ $done['date'] }}</span>@if($done['time']) الساعة <span dir="ltr">{{ $done['time'] }}</span>@endif</p>
        @if($done['number'])<p class="tm-num">دورك رقم {{ $done['number'] }}</p>@endif
        @if($bookWa)<a class="tm-main tm-wa" target="_blank" rel="noopener" href="https://wa.me/{{ $bookWa }}?text={{ rawurlencode('حجز جديد: '.$done['name'].' يوم '.$done['date'].($done['time'] ? ' الساعة '.$done['time'] : '')) }}">ابعت تأكيد للعيادة على واتساب</a>@endif
      @endif
      <p>هنتواصل معاك للتأكيد.</p></div>
  @else
    <ol class="tm-steps"><li>الموعد</li><li>بياناتك</li><li>التأكيد</li></ol>
    <p class="tm-err">{{ $errors->first() }}</p>
    <form method="post" action="{{ isset($slug) ? route('site.book', $slug) : '#' }}" data-demo="{{ isset($slug) ? 0 : 1 }}" novalidate>@csrf
      <fieldset>
        @if($show('service'))<label>الخدمة<select name="service" {{ $req('service') }}>@foreach($services as $x)<option @selected(old('service') === $x)>{{ $x }}</option>@endforeach</select></label>@endif
        <div id="tm-cal"></div>
        <input type="hidden" name="date" value="{{ old('date') }}"><input type="hidden" name="time" value="">
        <div id="tm-clock"></div>
      </fieldset>
      <fieldset><label>الاسم<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
        <label>رقم الواتساب<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required></label>
        @if($show('email'))<label>البريد الإلكتروني<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" {{ $req('email') }}></label>@endif
        @foreach($bk['custom'] as $i => $f)<label>{{ $f['label'] }}<input name="custom[{{ $i }}]" value="{{ old("custom.$i") }}" maxlength="200" {{ empty($f['required']) ? '' : 'required' }}></label>@endforeach
        @if($show('note'))<label>ملاحظات<input name="note" value="{{ old('note') }}" {{ $req('note') }}></label>@endif</fieldset>
      <fieldset><dl id="tm-sum"></dl></fieldset>
      <div class="tm-nav"><button type="button" data-back>السابق</button><button type="button" data-next class="tm-main">التالي</button><button type="submit" class="tm-main">تأكيد الحجز</button></div>
    </form>
  @endif
</dialog>
<div id="tm-social">@foreach($social as $label => [$url, $color, $icon])<a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}" style="background:{{ $color }}">{{ $icon }}</a>@endforeach<button type="button" data-tm-open>احجز</button></div>
<div id="tm-copy">© {{ now()->year }} Turath Med. جميع الحقوق محفوظة | Made by Turath Med</div>
<link rel="stylesheet" href="{{ asset('css/clock.css') }}?v=1">
<script src="{{ asset('js/clock.js') }}?v=1"></script>
<script>
(() => {
  const d = document.getElementById('tm-modal'), f = d.querySelector('form');
  const open = () => d.open || d.showModal();
  document.addEventListener('click', e => {
    if (e.target.closest('[data-tm-open], a[href="#tm-book"]')) { e.preventDefault(); e.stopPropagation(); open(); }
    if (e.target.closest('.tm-x')) d.close();
  }, true);
  if (@js((bool) $done || $errors->any())) open();
  if (!f) return;
  const cfg = @js(['queue' => $queue, 'off' => array_values(array_map('intval', $bk['days_off'])), 'first' => today()->toDateString(), 'last' => \App\Support\Booking::lastDay()->toDateString(), 'url' => isset($slug) ? route('site.slots', $slug) : null]);
  const steps = [...f.querySelectorAll('fieldset')], tabs = [...d.querySelectorAll('.tm-steps li')], err = d.querySelector('.tm-err');
  const back = f.querySelector('[data-back]'), next = f.querySelector('[data-next]'), send = f.querySelector('[type=submit]');
  const dateIn = f.elements.date, timeIn = f.elements.time, cal = f.querySelector('#tm-cal'), clock = f.querySelector('#tm-clock');
  const iso = x => x.getFullYear() + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + String(x.getDate()).padStart(2, '0');
  const parse = s => { const [y, m, day] = s.split('-').map(Number); return new Date(y, m - 1, day); };
  const first = parse(cfg.first), last = parse(cfg.last);
  let month = new Date(first.getFullYear(), first.getMonth(), 1), n = 0, asked = 0;
  const btn = (text, cls) => { const b = document.createElement('button'); b.type = 'button'; b.textContent = text; if (cls) b.className = cls; return b; };

  // التقويم: باقي الشهر الحالي وشهرين قدام
  function drawCal() {
    cal.replaceChildren();
    const head = document.createElement('div'); head.className = 'tm-mh';
    const prev = btn('‹ السابق'), nx = btn('التالي ›'), title = document.createElement('b');
    title.textContent = month.toLocaleDateString('ar-EG', { month: 'long', year: 'numeric' });
    prev.disabled = month <= first; nx.disabled = new Date(month.getFullYear(), month.getMonth() + 1, 1) > last;
    prev.onclick = () => { month.setMonth(month.getMonth() - 1); drawCal(); };
    nx.onclick = () => { month.setMonth(month.getMonth() + 1); drawCal(); };
    head.append(prev, title, nx);
    const grid = document.createElement('div'); grid.className = 'tm-grid';
    ['سبت', 'أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة'].forEach(x => { const s = document.createElement('small'); s.textContent = x; grid.append(s); });
    for (let i = 0; i < (month.getDay() + 1) % 7; i++) grid.append(document.createElement('i'));
    const days = new Date(month.getFullYear(), month.getMonth() + 1, 0).getDate();
    for (let i = 1; i <= days; i++) {
      const x = new Date(month.getFullYear(), month.getMonth(), i), b = btn(i, iso(x) === dateIn.value ? 'on' : '');
      b.disabled = x < first || x > last || cfg.off.includes(x.getDay());
      b.onclick = () => pick(iso(x));
      grid.append(b);
    }
    cal.append(head, grid);
  }

  async function pick(date) {
    dateIn.value = date; timeIn.value = ''; err.textContent = ''; drawCal();
    const me = ++asked;
    clock.replaceChildren(); clock.className = '';
    if (cfg.queue) { clock.textContent = 'هتاخد رقم دور بعد تأكيد الحجز.'; return; }
    let slots = [...Array(24)].map((_, i) => ({ t: String(9 + Math.floor(i / 2)).padStart(2, '0') + (i % 2 ? ':30' : ':00'), free: true }));
    if (cfg.url) {
      try { const r = await fetch(cfg.url + '?date=' + date, { headers: { Accept: 'application/json' } }); if (!r.ok) throw 0; slots = (await r.json()).slots; }
      catch (e) { if (me === asked) err.textContent = 'تعذر تحميل المواعيد، حاول تاني.'; return; }
    }
    if (me === asked) TmClock(clock, slots, t => { timeIn.value = t; err.textContent = ''; });
  }

  const valid = () => {
    if (n === 0 && (!dateIn.value || (!cfg.queue && !timeIn.value))) { err.textContent = !dateIn.value ? 'اختار اليوم الأول.' : 'اختار الساعة.'; return false; }
    return [...steps[n].querySelectorAll('input:not([type=hidden]),select')].every(i => i.reportValidity());
  };
  const show = () => {
    steps.forEach((s, i) => s.hidden = i !== n);
    tabs.forEach((t, i) => t.classList.toggle('on', i <= n));
    back.hidden = n === 0; next.hidden = n === 2; send.hidden = n !== 2;
    if (n === 2) {
      const sum = document.getElementById('tm-sum'); sum.replaceChildren();
      [['الخدمة','service'],['اليوم','date'],['الساعة','time'],['الاسم','name'],['الواتساب','phone'],['البريد','email']].forEach(([label, key]) => {
        if (!f.elements[key] || (key === 'time' && cfg.queue)) return;
        const dt = document.createElement('dt'), dd = document.createElement('dd');
        dt.textContent = label; dd.textContent = f.elements[key].value || '—'; sum.append(dt, dd);
      });
    }
  };
  next.onclick = () => { if (valid()) { err.textContent = ''; n++; show(); } };
  back.onclick = () => { n--; show(); };
  f.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && n < 2) { e.preventDefault(); next.click(); } });
  f.addEventListener('submit', e => { if (f.dataset.demo === '1') { e.preventDefault(); alert('ده عرض تجريبي'); } });
  drawCal(); show();
  if (dateIn.value) pick(dateIn.value);
})();
</script>
<style>
body{overflow-x:hidden}#preloader,.preloader,#loading-area,.loader-wrapper,#loader,.page-loader{display:none!important}
#tm-book{padding:56px 16px;background:#eef6f3;color:#1d2f4a;text-align:center;font-family:inherit}
#tm-book h2{color:var(--tm,#1d2f4a);margin:0 0 20px}
#tm-book .tm-main,#tm-modal .tm-main{background:var(--tm,#1d2f4a);color:#fff;border:0;border-radius:40px;padding:12px 34px;font:700 16px inherit;cursor:pointer}
#tm-modal{margin:auto;width:min(460px,94vw);max-height:92vh;overflow-y:auto;box-sizing:border-box;border:0;border-radius:24px;padding:28px;color:#1d2f4a;background:#fff;box-shadow:0 30px 80px #0005;font-family:Cairo,Tahoma,sans-serif;text-align:right}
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
#tm-modal .tm-err:empty{display:none}
#tm-modal .tm-mh{display:flex;justify-content:space-between;align-items:center;margin:6px 0}
#tm-modal .tm-mh button{border:0;background:#eef1f7;border-radius:20px;padding:6px 12px;cursor:pointer;color:#1d2f4a;font:inherit;font-size:13px}
#tm-modal .tm-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px;text-align:center;margin-bottom:14px}
#tm-modal .tm-grid small{font-size:10px;color:#64748b}
#tm-modal .tm-grid button{height:38px;padding:0;border:0;border-radius:10px;background:#eef6f3;color:#1d2f4a;font:700 14px inherit;cursor:pointer}
#tm-modal .tm-grid button.on{background:var(--tm,#1d2f4a);color:#fff}
#tm-modal button:disabled{opacity:.28;cursor:not-allowed}
#tm-modal .tm-num{font-size:26px;font-weight:700;color:var(--tm,#1d2f4a)}
#tm-modal .tm-wa{display:inline-block;background:#1f9d55;text-decoration:none}
</style>
