<section class="card card-narrow empty">
    @can('manage-organization')
        <p>Belum ada tahun anggaran. Tambahkan TA dan akademinya untuk mulai menyusun jadwal.</p>
        <a class="btn" href="{{ route('fiscal-years.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah tahun anggaran</a>
    @else
        <p>Belum ada tahun anggaran. Tahun anggaran disiapkan oleh Super Admin.</p>
    @endcan
</section>
