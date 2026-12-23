{{-- Pass the choices as <option> elements in the slot. --}}
@props(['disabled' => false, 'invalid' => false])

<select @disabled($disabled) @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'field']) }}>
    {{ $slot }}
</select>
