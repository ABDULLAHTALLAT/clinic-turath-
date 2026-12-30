<link href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css" rel="stylesheet">
<div class="langs" style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;align-items:center">
  @foreach(config('languages') as $code => $lang)
    @php $flag = $lang['flag'] ?? strtolower(setting('country', session('country', 'EG'))); @endphp
    <a href="{{ route('lang', $code) }}" title="{{ $lang['name'] }}" style="display:inline-flex;gap:5px;align-items:center;padding:4px 9px;border-radius:20px;font-size:12px;border:1px solid {{ app()->getLocale() === $code ? '#3f4fa6' : '#d5dbe8' }};font-weight:{{ app()->getLocale() === $code ? 700 : 400 }}"><span class="fi fi-{{ $flag }}"></span>{{ strtoupper($code) }}</a>
  @endforeach
</div>
