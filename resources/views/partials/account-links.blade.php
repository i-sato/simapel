<a class="account-link" href="{{ route('account.password.edit') }}">Keamanan akun</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="account-link">Keluar</button>
</form>
