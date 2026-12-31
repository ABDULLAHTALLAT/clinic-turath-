@props(['selected' => []])
<fieldset class="pick">
  <legend>{{ t('اختر لغتين') }}</legend>
  <div class="pick-grid">
    @foreach(config('languages') as $code => $lang)
      <label><input type="checkbox" name="languages[]" value="{{ $code }}" @checked(in_array($code, $selected))><span class="fi fi-{{ $lang['flag'] ?? strtolower(setting('country', session('country', 'EG'))) }}"></span>{{ $lang['name'] }}</label>
    @endforeach
  </div>
  <p class="pick-msg" hidden>{{ t('هي لغتين بس') }}</p>
  @error('languages')<p class="pick-msg">{{ $message }}</p>@enderror
</fieldset>
<script>
(function(){ const set = document.currentScript.previousElementSibling, msg = set.querySelector('.pick-msg');
  set.addEventListener('change', e => {
    const over = set.querySelectorAll('input:checked').length > 2;
    if (over) e.target.checked = false;
    msg.hidden = !over;
  });
})();
</script>
