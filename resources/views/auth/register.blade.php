@extends('auth.app')

@section('content')
<form method="POST" action="{{ route('postRegister') }}">
    @csrf
    <table cellpadding="5">
        <tr>
            <td><label for="name">Nama</label></td>
            <td><input type="text" name="name"></td>
        </tr>
        <tr>
            <td><label for="email">Username</label></td>
            <td><input type="text" name="username"></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" name="password"></td>
        </tr>
        <tr>
            <td>Konfirmasi Password</td>
            <td><input type="password" name="password_confirmation"></td>
        </tr>
        <tr>
            <td></td><label for="role">Role</label></td>
            <td>
                <p>Sudah Punya Akun?
                    <a href="{{ route('login') }}">Masuk</a>
                </p>
            </td>
            <td align="center">
                <button type="submit">Daftar</button>
            </td>
        </tr>
    </table>
</form>
@endsection