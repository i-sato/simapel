@use(App\View\PeriodText)
<section class="card" aria-labelledby="berjalan-heading" data-range-part="berjalan">
    <h2 id="berjalan-heading">Sedang berjalan</h2>
    @if ($ongoing->isEmpty())
        <p class="muted">Tidak ada pelatihan yang sedang berjalan.</p>
    @else
        <p class="muted">Pilih nama pelatihan untuk membuka daftar pertanggungjawaban.</p>
        <div class="table-wrap">
            <table class="table-stacked">
                <thead><tr><th scope="col">Kelengkapan</th><th scope="col">Pelatihan</th><th scope="col">Lokasi</th><th scope="col">Tanggal pelaksanaan</th></tr></thead>
                <tbody>
                    @foreach ($ongoing as $training)
                        @php($completeness = $training->completeness())
                        <tr>
                            <td data-label="Kelengkapan">{{ $completeness->label() }}<progress class="progress" max="{{ max(1, $completeness->total) }}" value="{{ $completeness->done() }}" aria-hidden="true"></progress></td>
                            <td data-label="Pelatihan"><a href="{{ $dashboardUrl(['pertanggungjawaban' => $training->id]) }}">{{ $training->title() }}</a></td>
                            <td data-label="Lokasi">{{ $training->execution->location }}</td>
                            <td data-label="Tanggal pelaksanaan">{{ PeriodText::of($training->dates()) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
