@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'options' => [], 'span' => 1, 'placeholder' => null, 'list' => null, 'step' => null, 'min' => null])
@php $v = old($name, $value); @endphp
<div class="field {{ $span == 2 ? 'span2' : '' }}">
  <label for="{{ $name }}">{{ $label }} @if($required)<b>*</b>@endif</label>
  @if($type === 'select')
    <select name="{{ $name }}" id="{{ $name }}" @required($required)>
      <option value="">— {{ t('اختر') }} —</option>
      @foreach($options as $k => $o)<option value="{{ $k }}" @selected((string) $v === (string) $k)>{{ $o }}</option>@endforeach
    </select>
  @elseif($type === 'textarea')
    <textarea name="{{ $name }}" id="{{ $name }}" placeholder="{{ $placeholder }}" @required($required)>{{ $v }}</textarea>
  @else
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $v }}" placeholder="{{ $placeholder }}" @if($list) list="{{ $list }}" @endif @if($step) step="{{ $step }}" @endif @if($min !== null) min="{{ $min }}" @endif @required($required)>
  @endif
  @error($name)<small class="err">{{ $message }}</small>@enderror
</div>
