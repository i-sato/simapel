{{-- Dialog dan panel samping halaman detail. Hanya satu yang tampil, sesuai alamat halaman. --}}
@use(App\Domain\Accountability\EvidenceKind)
@use(App\Domain\Accountability\EvidenceScope)
@use(App\Domain\Execution\Execution)
@use(App\Domain\Execution\LetterStatus)
@use(App\Domain\Execution\PlanStatus)
@use(App\View\PeriodText)
@php
    $closeUrl = $detailUrl();
    $kinds = collect(EvidenceKind::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]);
    $needsEvidence = in_array($panel, ['ubah-bukti', 'tidak-berlaku', 'hapus-bukti'], true);
    $isAllowed = match ($panel) {
        'kembalikan' => $plan === PlanStatus::Submitted,
        'hapus' => Execution::canDelete($plan),
        'hapus-bukti' => $editedEvidence !== null && $editedEvidence->standard_evidence_id === null,
        default => ! $needsEvidence || $editedEvidence !== null,
    };
@endphp
@if ($panel && $isAllowed || $editedLetter)
    @section('panel')
        @if ($editedLetter)
            <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="spf-panel-heading">
                <form method="POST" action="{{ route('executions.letters.update', [$execution, $editedLetter]) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="training_id" value="{{ $selected->id }}">
                    <div class="drawer-head">
                        <h2 id="spf-panel-heading">Perbarui SPF</h2>
                        <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                    </div>
                    <p class="muted">Surat Permohonan Fasilitasi kepada mitra.</p>
                    <dl class="facts"><dt>Mitra penerima</dt><dd>{{ $editedLetter->partner->name }}</dd></dl>
                    <x-select-field name="creator_id" label="Pembuat SPF" placeholder="Pilih pegawai" autofocus :value="(string) old('creator_id', $editedLetter->creator_id)" :options="$employees" />
                    <x-select-field name="letter_status" label="Status" required :value="old('letter_status', $editedLetter->status->value)" :options="collect(LetterStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])" />
                    <x-text-field name="letter_url" label="Tautan surat" optional type="url" pattern="https://.*" title="Tautan harus diawali https://." maxlength="500" placeholder="https://" :value="old('letter_url', $editedLetter->url)" />
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                        <button type="submit" class="btn">Simpan SPF</button>
                    </div>
                </form>
            </dialog>
        @elseif ($panel === 'kembalikan')
            <dialog class="modal" open data-close-url="{{ $closeUrl }}" aria-labelledby="kembalikan-heading">
                <form method="POST" action="{{ route('executions.return', $execution) }}" class="stack">
                    @csrf
                    <div class="drawer-head">
                        <h2 id="kembalikan-heading">Kembalikan rencana</h2>
                        <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                    </div>
                    <x-text-area name="return_note" label="Catatan perbaikan" maxlength="1000" required autofocus :value="old('return_note')" />
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                        <button type="submit" class="btn">Kembalikan rencana</button>
                    </div>
                </form>
            </dialog>
        @elseif ($panel === 'hapus')
            <dialog class="modal" open data-close-url="{{ $closeUrl }}" aria-labelledby="hapus-heading">
                <form method="POST" action="{{ route('executions.destroy', $execution) }}" class="stack">
                    @csrf
                    @method('DELETE')
                    <h2 id="hapus-heading">Hapus draf {{ $execution->location }}?</h2>
                    <p>{{ $execution->trainings->count() }} pelatihan, SPF, dan tautan bukti di dalamnya ikut terhapus dari SIMAPEL dan tidak dapat dikembalikan. Berkas aslinya tidak terhapus.</p>
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}" autofocus>Batal</a>
                        <button type="submit" class="btn btn-danger">Hapus draf</button>
                    </div>
                </form>
            </dialog>
        @elseif ($panel === 'tambah-bukti' || $panel === 'ubah-bukti')
            @php($evidence = $panel === 'ubah-bukti' ? $editedEvidence : null)
            <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="bukti-panel-heading">
                <form method="POST" action="{{ $evidence ? route('evidences.update', $evidence) : route('evidences.store', $execution) }}">
                    @csrf
                    @if ($evidence)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="training_id" value="{{ $selected->id }}">
                    <div class="drawer-head">
                        <h2 id="bukti-panel-heading">{{ $evidence ? 'Ubah bukti' : 'Tambah bukti' }}</h2>
                        <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                    </div>
                    <p class="muted">{{ ! $evidence ? $selected->title() : ($evidence->training_id ? 'Khusus '.$selected->title() : 'Berlaku untuk semua pelatihan di pelaksanaan ini') }}</p>
                    <x-text-field name="name" label="Nama bukti" maxlength="150" required :autofocus="! $evidence" :value="old('name', $evidence?->name)" />
                    @if ($evidence?->standard_evidence_id)
                        <p class="help">Bukti standar. Jenis {{ $evidence->kind->label() }} dan sifat wajibnya tidak dapat diubah.</p>
                    @else
                        <x-select-field name="kind" label="Jenis" required placeholder="Pilih jenis" :value="old('kind', $evidence?->kind->value ?? '')" :options="$kinds" />
                    @endif
                    @unless ($evidence)
                        <x-select-field name="scope" label="Berlaku untuk" required :value="old('scope', EvidenceScope::Training->value)" :options="[EvidenceScope::Training->value => 'Pelatihan ini', EvidenceScope::Execution->value => 'Semua pelatihan di pelaksanaan ini']" />
                    @endunless
                    <x-text-field name="url" label="Tautan bukti" optional type="url" pattern="https://.*" title="Tautan harus diawali https://." maxlength="500" placeholder="https://" :autofocus="(bool) $evidence" :value="old('url', $evidence?->url)" />
                    <x-text-field name="document_date" label="Tanggal dokumen" optional type="date" :value="old('document_date', $evidence?->document_date?->format('Y-m-d'))" />
                    @unless ($evidence?->standard_evidence_id)
                        <input type="hidden" name="required" value="0">
                        <label class="choice"><input type="checkbox" name="required" value="1" @checked(old('required', $evidence === null || $evidence->requirement !== App\Domain\Accountability\EvidenceRequirement::Optional))>Wajib untuk kelengkapan</label>
                    @endunless
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                        <button type="submit" class="btn">Simpan bukti</button>
                    </div>
                </form>
            </dialog>
        @elseif ($panel === 'tidak-berlaku')
            <dialog class="modal" open data-close-url="{{ $closeUrl }}" aria-labelledby="tidak-berlaku-heading">
                <form method="POST" action="{{ route('evidences.waive', $editedEvidence) }}" class="stack">
                    @csrf
                    <input type="hidden" name="training_id" value="{{ $selected->id }}">
                    <div>
                        <h2 id="tidak-berlaku-heading">Tandai tidak berlaku</h2>
                        <p class="muted">{{ $editedEvidence->name }} · {{ $execution->location }}, {{ PeriodText::of($execution->period()) }}</p>
                    </div>
                    <p>Bukti ini tidak dihitung dalam kelengkapan.</p>
                    <x-text-area name="reason" label="Alasan" maxlength="500" required autofocus placeholder="Misalnya peserta tidak menginap" :value="old('reason')" />
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                        <button type="submit" class="btn">Tandai tidak berlaku</button>
                    </div>
                </form>
            </dialog>
        @elseif ($panel === 'hapus-bukti')
            <dialog class="modal" open data-close-url="{{ $closeUrl }}" aria-labelledby="hapus-bukti-heading">
                <form method="POST" action="{{ route('evidences.destroy', $editedEvidence) }}" class="stack">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="training_id" value="{{ $selected->id }}">
                    <h2 id="hapus-bukti-heading">Hapus {{ $editedEvidence->name }}?</h2>
                    <p>Tautannya ikut terhapus dari SIMAPEL. Berkas aslinya tidak terhapus.</p>
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}" autofocus>Batal</a>
                        <button type="submit" class="btn btn-danger">Hapus bukti</button>
                    </div>
                </form>
            </dialog>
        @else
            @php($isSyllabus = $panel === 'silabus')
            <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="tautan-heading">
                <form method="POST" action="{{ route('executions.trainings.links.update', [$execution, $selected, $panel]) }}">
                    @csrf
                    @method('PUT')
                    <div class="drawer-head">
                        <h2 id="tautan-heading">{{ $isSyllabus ? 'Tautan silabus' : 'Tautan daftar peserta' }}</h2>
                        <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                    </div>
                    <p class="muted">{{ $selected->title() }}</p>
                    <x-text-field name="url" label="Tautan" optional type="url" pattern="https://.*" title="Tautan harus diawali https://." maxlength="500" placeholder="https://" autofocus
                                  :value="old('url', $isSyllabus ? $selected->syllabus_url : $selected->participant_list_url)" :help="$isSyllabus ? null : 'Hanya Super Admin dan admin utama pelatihan ini yang dapat membukanya. Batasi juga akses berkasnya.'" />
                    <div class="drawer-actions">
                        <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                        <button type="submit" class="btn">Simpan tautan</button>
                    </div>
                </form>
            </dialog>
        @endif
    @endsection
@endif
