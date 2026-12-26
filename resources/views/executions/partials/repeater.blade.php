{{-- Isian berulang di dalam satu pelatihan. Tanpa JavaScript, satu baris kosong tetap dapat diisi. --}}
@php($rows = $row[$field] ?: [\App\View\TrainingFormRow::blankOf($field)])
<fieldset class="repeater" data-repeater>
    <legend @class(['sr-only' => $hideLegend ?? false])>{{ $legend }}</legend>
    <div data-rows>
        @foreach ($rows as $index => $item)
            @include('executions.partials.repeater-row')
        @endforeach
    </div>
    <template data-row-template>@include('executions.partials.repeater-row', ['index' => '__ROW__', 'item' => \App\View\TrainingFormRow::blankOf($field)])</template>
    <button type="button" class="btn btn-outline" data-add-row hidden><x-icon name="add" />Tambah {{ $unit }}</button>
</fieldset>
