<link href="{{ asset('vendor/flags.css') }}" rel="stylesheet">
@php
  $langs = ui_languages();
  $flag = fn ($l) => $l['flag'] ?? strtolower(setting('country', session('country', 'EG')));
  $current = config('languages.'.app()->getLocale(), config('languages.ar'));
@endphp
<details class="lang-dd">
  <summary><span class="lang-title">{{ t('اللغة') }}</span><span class="lang-now"><span class="fi fi-{{ $flag($current) }}"></span>{{ $current['name'] }}</span></summary>
  <div class="lang-menu">
    @foreach($langs as $code => $lang)
      <a href="{{ route('lang', $code) }}" @class(['on' => app()->getLocale() === $code])><span class="fi fi-{{ $flag($lang) }}"></span>{{ $lang['name'] }}</a>
    @endforeach
  </div>
</details>
@once<script>document.addEventListener('click', e => document.querySelectorAll('.lang-dd[open]').forEach(d => { if (!d.contains(e.target)) d.removeAttribute('open') }))</script>@endonce
