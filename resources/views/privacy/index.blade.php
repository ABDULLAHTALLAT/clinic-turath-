@php
  $code = request('country', setting('country', session('country', 'EG')));
  $code = array_key_exists($code, config('countries')) ? $code : 'EG';
  $sections = [
    'البيانات التي نجمعها' => 'بيانات الحساب والعيادة، وبيانات المرضى التي تدخلها العيادة أو المريض: الاسم ووسائل التواصل والمواعيد والتقارير والوصفات والفواتير والتحاليل والأشعة.',
    'لماذا نستخدمها' => 'لتشغيل العيادة: حجز المواعيد وإرسال التذكيرات وحفظ السجل الطبي وإصدار الفواتير. لا نبيع البيانات ولا نستخدمها في الإعلانات.',
    'من يطلع عليها' => 'موظفو العيادة حسب صلاحياتهم. يُسجل من أضاف أو عدل أو حذف أو نزّل الملفات.',
    'أطراف خارجية' => 'مزود الاستضافة ومزود البريد، وMeta عند تفعيل رسائل واتساب.',
    'مدة الحفظ' => 'تُحفظ السجلات الطبية للمدة التي تلزم بها أنظمة الدولة.',
    'حقوقك' => 'يمكنك طلب الاطلاع على بياناتك أو تصحيحها أو حذفها أو إيقاف رسائل واتساب بالتواصل مع العيادة.',
    'الأمان' => 'الملفات المرفوعة محفوظة في مكان خاص، وكلمات المرور مشفرة.',
  ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ t('سياسة الخصوصية') }}</title><link href="{{ asset('css/app.css') }}?v=8" rel="stylesheet"></head>
<body style="padding:16px">
<div class="card" style="max-width:760px;margin:20px auto;line-height:1.9">
  <x-languages />
  <h1>{{ t('سياسة الخصوصية') }}</h1>
  <p>@foreach(config('countries') as $c => $info)<a href="{{ route('privacy', ['country' => $c]) }}" style="margin-inline-end:10px;font-weight:{{ $c === $code ? 800 : 400 }}"><span class="fi fi-{{ strtolower($c) }}"></span> {{ tx($info['ar'], $info['en']) }}</a>@endforeach</p>
  <p><b>{{ t('القانون المرجعي') }}:</b> {{ t(config('privacy.'.$code)) }}</p>
  @foreach($sections as $title => $body)<h3>{{ t($title) }}</h3><p>{{ t($body) }}</p>@endforeach
</div>
</body>
</html>
