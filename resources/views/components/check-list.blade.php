{{-- Memilih beberapa butir dari daftar panjang. `options` berupa id => label; pencarian diaktifkan execution-form.js. --}}
@props(['name', 'label', 'options', 'selected' => [], 'help' => null, 'search', 'empty'])
<fieldset class="field full check-list" data-check-list @if ($help || $errors->has($name)) aria-describedby="{{ trim(($help ? "{$name}-help " : '').($errors->has($name) ? "{$name}-error" : '')) }}" @endif>
    <legend>{{ $label }} <span class="muted" data-check-count></span></legend>
    @if ($help)<p class="help" id="{{ $name }}-help">{{ $help }}</p>@endif
    @if ($options->isEmpty())
        <p class="muted">{{ $empty }}</p>
    @else
        <div class="field" data-check-search hidden>
            <label for="{{ $name }}-search">{{ $search }}</label>
            <input type="search" id="{{ $name }}-search" autocomplete="off">
        </div>
        <div class="check-options">
            {{-- Yang sudah dipilih tampil lebih dulu agar tidak tersembunyi di bawah gulir. --}}
            @foreach ($options->sortBy(fn ($text, $id) => ! in_array((string) $id, $selected, true)) as $id => $text)
                <label class="check-option"><input type="checkbox" name="{{ $name }}[]" value="{{ $id }}" @checked(in_array((string) $id, $selected, true))><span>{{ $text }}</span></label>
            @endforeach
            <p class="muted" data-check-empty role="status" hidden>Tidak ada yang cocok.</p>
        </div>
    @endif
    @error($name)<p class="field-error" id="{{ $name }}-error" role="alert">{{ $message }}</p>@enderror
</fieldset>
