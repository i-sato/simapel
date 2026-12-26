{{-- Nama pegawai. Hanya Super Admin yang dapat membuka detailnya. --}}
@forelse ($people as $person)
    <div>@can('manage-organization')<a href="{{ route('employees.show', $person) }}">{{ $person->name }}</a>@else{{ $person->name }}@endcan</div>
@empty
    Belum diisi
@endforelse
