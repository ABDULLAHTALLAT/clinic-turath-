@php
    $names = ['ar' => 'العربية', 'en' => 'English', 'tr' => 'Türkçe', 'fr' => 'Français'];
    $langs = isset($clinic['languages']) ? explode(',', $clinic['languages']) : array_keys($names);
    $lang = in_array(request('lang'), $langs, true) ? request('lang') : $langs[0];
    $src = $clinic['src'] ?? 'ar';
    $tr = [
        'ar' => ['احجز موعدك', '{{ $tr[1] }}', 'الاسم', 'رقم الموبايل', 'سبب الزيارة (اختياري)', '{{ $tr[5] }}', '{{ $tr[6] }}', '{{ $tr[7] }}', 'واتساب'],
        'en' => ['Book an appointment', 'Request received. We will contact you to confirm.', 'Name', 'Mobile number', 'Reason for visit (optional)', 'Send booking request', 'Message us on WhatsApp', 'Call us', 'WhatsApp'],
        'tr' => ['Randevu alın', 'Talebiniz alındı. Onay için sizinle iletişime geçeceğiz.', 'Ad soyad', 'Cep telefonu', 'Ziyaret nedeni (isteğe bağlı)', 'Randevu talebi gönder', 'WhatsApp’tan yazın', 'Bizi arayın', 'WhatsApp'],
        'fr' => ['Prendre rendez-vous', 'Demande reçue. Nous vous contacterons pour confirmer.', 'Nom', 'Numéro de mobile', 'Motif de la visite (facultatif)', 'Envoyer la demande', 'Écrivez-nous sur WhatsApp', 'Appelez-nous', 'WhatsApp'],
    ][$lang];
    $wa = preg_replace('/\D/', '', $clinic['phone'] ?? '');
    if (strlen($wa) === 11 && str_starts_with($wa, '01')) $wa = '2'.$wa;
@endphp
<div id="tm-lang" class="notranslate" translate="no">@if(count($langs) > 1)@foreach($langs as $l)<a href="{{ url()->current() }}?lang={{ $l }}">{{ $names[$l] }}</a>@endforeach @endif</div>
<section id="tm-book" class="notranslate" translate="no" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}">
  <h2>{{ $tr[0] }}</h2>
  @if(session('booked'))<p>تم استلام طلبك، هنتواصل معاك للتأكيد.</p>@endif
  @if($errors->any())<p>{{ $errors->first() }}</p>@endif
  <form method="post" action="{{ isset($slug) ? route('site.book', $slug) : '#' }}" @unless(isset($slug)) onsubmit="alert('ده عرض تجريبي');return false" @endunless>@csrf
    <input name="name" placeholder="{{ $tr[2] }}" required><input name="phone" type="tel" placeholder="{{ $tr[3] }}" required>
    <input name="date" type="date" min="{{ now()->toDateString() }}" required><input name="note" placeholder="{{ $tr[4] }}">
    <button>تأكيد طلب الحجز</button>
  </form>
  @if($wa)<p><a href="https://wa.me/{{ $wa }}">راسلنا على واتساب</a> | <a href="tel:{{ $clinic['phone'] }}">اتصل بنا</a></p>@endif
  <p>{{ $clinic['address'] }}</p>
</section>
<div style="text-align:center;padding:14px;background:#1d2f4a;color:#fff;font:600 14px sans-serif;direction:ltr">Made by Turath Med</div>
@if($wa)<a id="tm-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="واتساب">{{ $tr[8] }}</a>@endif
<script>
(() => {
  const lang = @js($lang), src = @js($src);
  document.documentElement.lang = lang;
  document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
  const value = lang === src ? '' : '/' + src + '/' + lang;
  document.cookie = 'googtrans=' + value + ';path=/' + (value ? '' : ';max-age=0');
  if (!value) return;
  window.tmTranslate = () => new google.translate.TranslateElement({pageLanguage: src, autoDisplay: false}, 'tm-gt');
  const s = document.createElement('script');
  s.src = 'https://translate.google.com/translate_a/element.js?cb=tmTranslate';
  document.body.append(s);
})();
</script>
<div id="tm-gt" style="display:none"></div>
<style>
#tm-lang{position:fixed;right:12px;bottom:16px;z-index:99999;display:flex;gap:4px;direction:ltr}
#tm-lang a{background:#1d2f4a;color:#fff;padding:8px 10px;border-radius:8px;font:600 13px sans-serif}
.skiptranslate iframe{display:none!important}body{top:0!important}
body{overflow-x:hidden}
#tm-book{padding:56px 16px;background:#eef6f3;color:#1d2f4a;text-align:center;font-family:Cairo,sans-serif}
#tm-book h2{color:#1d2f4a;margin:0 0 20px}
#tm-book form{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(min(240px,100%),1fr));max-width:720px;margin:0 auto 16px}
#tm-book input,#tm-book button{width:100%;box-sizing:border-box;height:48px;padding:0 14px;border:1px solid #b9cfc7;border-radius:8px;background:#fff;color:#1d2f4a;font:inherit}
#tm-book button{grid-column:1/-1;background:#1d2f4a;color:#fff;cursor:pointer}
#tm-wa{position:fixed;left:16px;bottom:16px;z-index:99999;background:#25d366;color:#fff;padding:12px 20px;border-radius:40px;font:700 15px sans-serif;box-shadow:0 6px 18px #0004}
</style>
