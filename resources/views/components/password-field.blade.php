{{-- Isian kata sandi dengan tombol tampilkan. Tombol diaktifkan simapel.js; tanpa JavaScript tetap tersembunyi. --}}
@props(['name', 'label', 'id' => $name, 'full' => false])
<div @class(['field', 'full' => $full])>
    <label for="{{ $id }}" id="{{ $id }}-label">{{ $label }}</label>
    <div class="password-field">
        <input id="{{ $id }}" type="password" name="{{ $name }}" required {{ $attributes }}>
        <button type="button" class="password-toggle" aria-controls="{{ $id }}" aria-label="Tampilkan kata sandi" aria-describedby="{{ $id }}-label" hidden>
            <x-icon name="visibility" />
            <x-icon name="visibility-off" hidden />
        </button>
    </div>
</div>
