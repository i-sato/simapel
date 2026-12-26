<a class="account-link" href="{{ route('account.password.edit') }}">Keamanan akun</a>
@can('manage-organization')
    <a class="account-link" href="{{ route('fiscal-years.index') }}">Tahun anggaran dan akademi</a>
    <a class="account-link" href="{{ route('standard-evidences.index') }}">Daftar bukti standar</a>
    <a class="account-link" href="{{ route('audit-logs.index') }}">Log audit</a>
@endcan
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="account-link">Keluar</button>
</form>
