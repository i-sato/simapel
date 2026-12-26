@php
    $prefix = "trainings.{$key}";
    $hasError = collect($errors->keys())->contains(fn ($field) => str_starts_with($field, $prefix.'.'));
    $options = fn (string $enum) => collect($enum::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]);
    $noYes = ['0' => 'Tidak', '1' => 'Ya'];
@endphp
<details class="training" data-training @if ($open || $hasError) open @endif>
    <summary><span data-training-title>Pelatihan</span></summary>
    <div class="training-body">
        <input type="hidden" name="trainings[{{ $key }}][id]" value="{{ $row['id'] }}">
        <div class="form-grid">
            <x-select-field :name="$prefix.'.academy_id'" label="Akademi" required data-academy>
                <option value="">Pilih akademi</option>
                @foreach ($years as $year)
                    @php($choices = $year->academies->filter(fn ($academy) => $academy->is_active || (string) $academy->id === $row['academy_id']))
                    @if ($choices->isNotEmpty())
                        <optgroup label="{{ $year->label() }}" data-year="{{ $year->year }}">
                            @foreach ($choices as $academy)
                                <option value="{{ $academy->id }}" @selected((string) $academy->id === $row['academy_id'])>{{ $academy->code }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </x-select-field>
            <x-text-field :name="$prefix.'.theme'" label="Tema" maxlength="200" required :value="$row['theme']" data-theme />
            <x-select-field :name="$prefix.'.level'" label="Level" required placeholder="Pilih level" :value="$row['level']" :options="$options(\App\Domain\Execution\TrainingLevel::class)" />
            <x-text-field :name="$prefix.'.batch'" label="Batch" optional type="number" min="1" max="999" :value="$row['batch']" />
            <x-text-field :name="$prefix.'.starts_on'" label="Tanggal mulai pelaksanaan" type="date" :value="$row['starts_on']" data-start />
            <x-text-field :name="$prefix.'.ends_on'" label="Tanggal selesai pelaksanaan" type="date" :value="$row['ends_on']" data-end />
        </div>
        <div class="notice info" data-outside-period role="status" hidden><x-icon name="info" /><span></span></div>
        <div class="form-grid training-more">
            <x-text-field :name="$prefix.'.target_participants'" label="Target peserta" optional type="number" min="1" max="1000000" :value="$row['target_participants']" />
            <x-text-field :name="$prefix.'.training_hours'" label="JP" optional type="number" min="1" max="10000" :value="$row['training_hours']" />
            <x-text-field :name="$prefix.'.syllabus_url'" label="Silabus" optional full type="url" pattern="https://.*" title="Tautan harus diawali https://." maxlength="500" placeholder="https://" :value="$row['syllabus_url']" />
        </div>
        <details class="terms">
            <summary>Ketentuan pelatihan</summary>
            <div class="form-grid">
                <x-select-field :name="$prefix.'.method'" label="Metode pelaksanaan" :value="$row['method']" :options="$options(\App\Domain\Execution\TrainingMethod::class)" />
                <x-select-field :name="$prefix.'.audience'" label="Sasaran peserta" :value="$row['audience']" :options="$options(\App\Domain\Execution\TrainingAudience::class)" />
                <x-select-field :name="$prefix.'.zoning'" label="Zonasi" :value="$row['zoning']" :options="$options(\App\Domain\Execution\TrainingZoning::class)" />
                <x-select-field :name="$prefix.'.selection_flow'" label="Alur seleksi" :value="$row['selection_flow']" :options="$options(\App\Domain\Execution\SelectionFlow::class)" />
                <x-select-field :name="$prefix.'.has_mid_test'" label="Mid test" :value="$row['has_mid_test']" :options="$noYes" />
                <x-select-field :name="$prefix.'.hours_in_syllabus'" label="JP per materi tercantum di silabus" :value="$row['hours_in_syllabus']" :options="$noYes" />
                <x-select-field :name="$prefix.'.certification'" label="Sertifikasi" :value="$row['certification']" :options="$options(\App\Domain\Execution\Certification::class)" data-certification />
                <x-text-field :name="$prefix.'.certification_body'" label="LSP" optional maxlength="150" :value="$row['certification_body']" help="Diisi bila ada sertifikasi." data-certification-body />
                <x-select-field :name="$prefix.'.certificate_shows_score'" label="Certificate of completion menampilkan nilai" :value="$row['certificate_shows_score']" :options="$noYes" />
            </div>
        </details>
        @if ($removable)
            <button type="button" class="link-button danger" data-remove-training hidden>Hapus pelatihan ini</button>
        @endif
    </div>
</details>
