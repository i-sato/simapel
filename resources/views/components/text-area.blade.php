{{-- Isian teks panjang yang wajib diisi. --}}
@props(['name', 'label', 'value' => ''])
<div class="field">
    <label for="{{ $name }}">{{ $label }} <span class="muted">(wajib diisi)</span></label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>{{ $value }}</textarea>
    @error($name)<p class="field-error" id="{{ $name }}-error" role="alert">{{ $message }}</p>@enderror
</div>
