@props(['selected' => []])
<fieldset class="pick">
  <legend>{{ t('اختر لغتين') }}</legend>
  <details class="msel">
    <summary><span data-empty="{{ t('اختر لغتين') }}">{{ collect($selected)->map(fn ($c) => config("languages.$c.name"))->filter()->join(' + ') ?: t('اختر لغتين') }}</span></summary>
    <div class="msel-list">
      @foreach(config('languages') as $code => $lang)
        <label><input type="checkbox" name="languages[]" value="{{ $code }}" data-name="{{ $lang['name'] }}" @checked(in_array($code, $selected))><span class="fi fi-{{ $lang['flag'] ?? strtolower(setting('country', session('country', 'EG'))) }}"></span>{{ $lang['name'] }}</label>
      @endforeach
    </div>
  </details>
  <p class="pick-msg" hidden>{{ t('هي لغتين بس') }}</p>
  @error('languages')<p class="pick-msg">{{ $message }}</p>@enderror
</fieldset>
<script>
(function(){ const set = document.currentScript.previousElementSibling, box = set.querySelector('.msel'),
    msg = set.querySelector('.pick-msg'), label = box.querySelector('summary span');
  set.addEventListener('change', e => {
    const over = set.querySelectorAll('input:checked').length > 2;
    if (over) e.target.checked = false;
    msg.hidden = !over;
    label.textContent = [...set.querySelectorAll('input:checked')].map(i => i.dataset.name).join(' + ') || label.dataset.empty;
  });
  document.addEventListener('click', e => { if (!box.contains(e.target)) box.removeAttribute('open'); });
})();
</script>
