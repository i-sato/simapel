{{-- Dirender saat halaman dibuka dan diambil ulang oleh execution-form.js ketika lokasi atau tanggal berubah. --}}
@use(App\Domain\Execution\Execution)
@use(App\View\PeriodText)
@if ($overlaps->sameLocation->isNotEmpty())
    <fieldset class="overlap">
        <legend><strong>Ada {{ $overlaps->sameLocation->count() }} pelaksanaan di lokasi dan tanggal yang beririsan</strong></legend>
        @if ($canJoin)
            <p class="muted">Pilih salah satu sebelum menyimpan.</p>
            @foreach ($overlaps->sameLocation as $other)
                @php($joinable = Execution::canEdit($other->plan_status))
                <label class="choice">
                    <input type="radio" name="placement" value="{{ $other->id }}" data-summary="{{ $other->location }}, {{ PeriodText::of($other->period()) }}" @checked($joinable && $placement === (string) $other->id) @disabled(! $joinable)>
                    <span>
                        <strong>Tambahkan pelatihan ke pelaksanaan ini</strong><br>
                        {{ $other->location }}, {{ PeriodText::of($other->period()) }} ({{ $other->trainings->map->title()->implode(', ') }})
                        <br><span class="muted">Pilih bila mitra dan panitianya sama.</span>
                        @unless ($joinable)<br><span class="muted">Rencananya sedang diajukan, jadi belum dapat ditambah.</span>@endunless
                    </span>
                </label>
            @endforeach
            <label class="choice"><input type="radio" name="placement" value="terpisah" @checked($placement === 'terpisah')><span><strong>Buat pelaksanaan terpisah</strong><br><span class="muted">Pilih bila mitra atau panitianya berbeda. Petugas dan logistiknya diisi sendiri.</span></span></label>
        @else
            <ul>
                @foreach ($overlaps->sameLocation as $other)
                    <li>{{ $other->location }}, {{ PeriodText::of($other->period()) }} ({{ $other->trainings->map->title()->implode(', ') }})</li>
                @endforeach
            </ul>
        @endif
    </fieldset>
@endif
@if ($overlaps->elsewhere->isNotEmpty())
    <details class="overlap">
        <summary>{{ $overlaps->elsewhere->count() }} pelaksanaan lain di tanggal yang beririsan</summary>
        <ul>
            @foreach ($overlaps->elsewhere as $other)
                <li>{{ $other->location }}, {{ PeriodText::of($other->period()) }}</li>
            @endforeach
        </ul>
    </details>
@endif
