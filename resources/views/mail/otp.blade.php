<div dir="{{ tx('rtl', 'ltr') }}" style="background:#eef6f3;padding:40px 12px;font-family:Tahoma,Arial,sans-serif;color:#1d2f4a;text-align:center">
<table role="presentation" align="center" width="100%" style="max-width:480px;background:#fff;border-radius:28px;border-collapse:separate;overflow:hidden">
<tr><td style="background:#1d2f4a;padding:30px;text-align:center"><span style="font-size:26px;font-weight:bold;color:#fff;letter-spacing:3px">TURATH <span style="color:#74b9a0">MED</span></span></td></tr>
<tr><td style="height:6px;background:#74b9a0"></td></tr>
<tr><td style="padding:34px 24px;text-align:center">
<div style="font-size:44px">🦷</div>
<h2 style="margin:8px 0">{{ tx('أهلاً', 'Hello') }} {{ $name }}</h2>
<p>{{ tx('استخدم الرمز ده لتأكيد حسابك', 'Use this code to confirm your account') }}</p>
<table role="presentation" align="center" dir="ltr" style="border-spacing:10px;margin:14px auto"><tr>
@foreach(str_split($code) as $d)<td style="width:54px;height:66px;border:2px solid #74b9a0;border-radius:14px;background:#f5faf8;font-size:34px;font-weight:bold;text-align:center">{{ $d }}</td>@endforeach
</tr></table>
<p style="color:#6b7a90;font-size:13px">{{ tx('صالح 10 دقائق. لا تشاركه مع أي شخص.', 'Valid for 10 minutes. Never share it.') }}</p>
</td></tr>
<tr><td style="background:#f5faf8;padding:16px;font-size:12px;color:#6b7a90;text-align:center">© {{ now()->year }} Turath Med</td></tr>
</table></div>
