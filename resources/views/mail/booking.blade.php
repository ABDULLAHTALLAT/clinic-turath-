<div dir="rtl" style="background:#eef6f3;padding:32px 12px;font-family:Tahoma,Arial,sans-serif;color:#1d2f4a;text-align:center">
<div style="max-width:460px;margin:auto;background:#fff;border-radius:24px;overflow:hidden">
<div style="background:#1d2f4a;color:#fff;padding:24px;font-size:22px;font-weight:bold">{{ $clinic }}</div>
<div style="padding:28px"><h2>أهلاً {{ $d['name'] }}</h2><p>استلمنا طلب حجزك، وهنتواصل معاك للتأكيد.</p>
<p style="background:#f5faf8;border:2px solid #74b9a0;border-radius:16px;padding:18px;font-size:18px">{{ $d['service'] ?? 'كشف' }}<br><b dir="ltr">{{ $d['date'] }} — {{ $d['time'] }}</b></p>
@if($phone)<p>للتواصل: <span dir="ltr">{{ $phone }}</span></p>@endif</div></div></div>
