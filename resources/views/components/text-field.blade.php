{{-- Isian berlabel dengan galat. `name` bertitik, mis. trainings.0.theme. `id` hanya perlu diisi bila nama yang sama tampil dua kali. --}}
@props(['name', 'label', 'value' => '', 'optional' => false, 'help' => null, 'full' => false, 'id' => null])
@php
    $id ??= str_replace('.', '-', $name);
    $segments = explode('.', $name);
    $htmlName = array_shift($segments).implode('', array_map(fn ($segment) => "[{$segment}]", $segments));
    $describedBy = trim(($help ? "{$id}-help " : '').($errors->has($name) ? "{$id}-error" : ''));
@endphp
<div @class(['field', 'full' => $full])>
    <label for="{{ $id }}">{{ $label }}@if ($optional) <span class="muted">(opsional)</span>@endif</label>
    <input id="{{ $id }}" name="{{ $htmlName }}" value="{{ $value }}" {{ $attributes }}
           @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @error($name) aria-invalid="true" @enderror>
    @if ($help)<p class="help" id="{{ $id }}-help">{{ $help }}</p>@endif
    @error($name)<p class="field-error" id="{{ $id }}-error" role="alert">{{ $message }}</p>@enderror
</div>
