@php($name = "{$prefix}.{$field}.{$index}")
<div class="repeater-row" data-row>
    @switch($field)
        @case('admin_ids')
            <x-select-field :name="$name" label="Admin utama Digitalent" placeholder="Pilih pegawai" :value="$item" :options="$employees" data-pick="Ketik untuk mencari pegawai" />
            @break
        @case('instructors')
            <x-text-field :name="$name.'.name'" label="Nama pengajar" maxlength="150" :value="$item['name']" />
            <x-text-field :name="$name.'.institution'" label="Institusi" maxlength="150" :value="$item['institution']" />
            @break
        @case('waves')
            <x-text-field :name="$name.'.opens_on'" label="Tanggal buka" type="date" :value="$item['opens_on']" data-opens />
            <x-text-field :name="$name.'.closes_on'" label="Tanggal tutup" type="date" :value="$item['closes_on']" data-closes />
            <x-text-field :name="$name.'.url'" label="Tautan pendaftaran" type="url" pattern="https://.*" title="Tautan harus diawali https://." maxlength="500" placeholder="https://" :value="$item['url']" />
            @break
        @case('region_targets')
            <x-text-field :name="$name.'.area'" label="Wilayah" maxlength="150" placeholder="Provinsi atau kabupaten/kota" :value="$item['area']" />
            <x-text-field :name="$name.'.participants'" label="Jumlah peserta" type="number" min="1" max="1000000" :value="$item['participants']" />
            @break
    @endswitch
    <button type="button" class="link-button danger" data-remove-row hidden>Hapus<span class="sr-only"> {{ $unit }} ini</span></button>
</div>
