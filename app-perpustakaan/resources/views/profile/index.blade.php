@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')

<h1>Profil Pengguna</h1>

<table class="info">
    <tr>
        <th>Nama</th>
        <td>{{ auth()->user()->name }}</td>
    </tr>
    <tr>
        <th>Role</th>
        <td>{{ ucfirst(auth()->user()->role) }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ auth()->user()->email }}</td>
    </tr>
</table>

<hr style="margin-top: 80px;">
<h4>Ganti Password</h4>

<form action="{{ route('profile.update', auth()->id()) }}" method="post">

    @csrf
    @method('put')

    <label for="current_password">Password Lama</label>
    <input type="text" name="current_password">
        @error('current_password')
            <div class="error">{{ $message }}</div>
        @enderror
    <label for="new_password">Password Baru</label>
    <input type="text" name="new_password">
        @error('new_password')
            <div class="error">{{ $message }}</div>
        @enderror
    <label for="current_password">Konfirmasi Password Baru</label>
    <input type="text" name="confirm_password">
        @error('confirm_password')
            <div class="error">{{ $message }}</div>
        @enderror

    <button type="submit" class="btn">Perbarui</button>
</form>


@endsection