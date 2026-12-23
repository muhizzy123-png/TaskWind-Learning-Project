@props(['disabled' => false, 'invalid' => false, 'value' => ''])

<textarea @disabled($disabled) @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['rows' => 4, 'class' => 'field']) }}>{{ $value }}</textarea>
