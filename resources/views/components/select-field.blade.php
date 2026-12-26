{{-- Pilihan berlabel. `options` berupa nilai => label; isi slot menggantikannya bila perlu optgroup.
    Dengan `data-pick`, combobox.js menjadikannya isian dengan pencarian. --}}
@props(['name', 'label', 'value' => '', 'options' => [], 'placeholder' => null])
@php
    $id = str_replace('.', '-', $name);
    $segments = explode('.', $name);
    $htmlName = array_shift($segments).implode('', array_map(fn ($segment) => "[{$segment}]", $segments));
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $htmlName }}" {{ $attributes }} @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected((string) $key === $value)>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    @isset($help)<p class="help">{{ $help }}</p>@endisset
    @error($name)<p class="field-error" id="{{ $id }}-error" role="alert">{{ $message }}</p>@enderror
</div>
