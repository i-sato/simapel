@if (session('success'))
    <div class="notice success" role="status"><x-icon name="check-circle" />{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="notice warning" role="status"><x-icon name="warning" />{{ session('warning') }}</div>
@endif
{{-- Panel samping menampilkan galat di isiannya sendiri; daftar ini akan tertutup panel. --}}
@if ($errors->any() && ! View::hasSection('panel'))
    <div class="notice error" role="alert">
        <x-icon name="error" />
        <div>
            <strong>Perlu diperiksa</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
