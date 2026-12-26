{{-- Dirender saat halaman dibuka dan diambil ulang oleh execution-form.js ketika lokasi atau tanggal berubah. --}}
@use(App\Domain\Execution\Execution)
@use(App\View\PeriodText)
@php($details = fn ($execution) => ($execution->partnerNames() ?: 'Mitra belum dipilih').' · '.$execution->trainings->whereNull('cancelled_at')->map->title()->implode(', '))
@if ($overlaps->sameLocation->isNotEmpty())
    <fieldset class="overlap">
        <legend><strong>Ada {{ $overlaps->sameLocation->count() }} pelaksanaan lain di lokasi dan tanggal ini</strong></legend>
        <p class="muted">Semuanya tampil dalam satu kelompok di kalender.@if ($canJoin) Bila mitra dan panitianya sama, pelatihan cukup ditambahkan ke pelaksanaan yang sudah ada.@endif</p>
        @foreach ($overlaps->sameLocation as $other)
            @php($summary = $other->location.', '.PeriodText::of($other->period()))
            @php($joinable = Execution::canEdit($other->plan_status))
            <div class="overlap-item">
                <p><strong>{{ $summary }}</strong> · {{ $other->delivery_mode->label() }}</p>
                <p class="muted">{{ $details($other) }}</p>
                @if ($canJoin && $joinable)
                    <label class="choice"><input type="checkbox" name="placement" value="{{ $other->id }}" data-summary="{{ $summary }}" @checked($placement === (string) $other->id)><span>Tambahkan pelatihan ke pelaksanaan ini<span class="sr-only">: {{ $summary }}</span></span></label>
                @elseif ($canJoin)
                    <p class="muted">Rencananya sedang diajukan, jadi belum dapat ditambah.</p>
                @endif
            </div>
        @endforeach
    </fieldset>
@endif
@if ($overlaps->elsewhere->isNotEmpty())
    <details class="overlap">
        <summary>{{ $overlaps->elsewhere->count() }} pelaksanaan lain di tanggal yang beririsan</summary>
        <ul>
            @foreach ($overlaps->elsewhere as $other)
                <li>{{ $other->location }}, {{ PeriodText::of($other->period()) }} · {{ $other->delivery_mode->label() }}<br><span class="muted">{{ $details($other) }}</span></li>
            @endforeach
        </ul>
    </details>
@endif
