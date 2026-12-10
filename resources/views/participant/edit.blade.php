@extends('layouts.app')

@section('content')
<h1>Edit Peserta</h1>

<form method="POST" action="{{ route('participants.update', $participant) }}">
    @csrf @method('PUT')

    <label>Nama</label>
    <input type="text" name="name" value="{{ old('name', $participant->name) }}">
    @error('name') <small>{{ $message }}</small> @enderror

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $participant->email) }}">
    @error('email') <small>{{ $message }}</small> @enderror

    <label>No. HP</label>
    <input type="text" name="phone" value="{{ old('phone', $participant->phone) }}">
    @error('phone') <small>{{ $message }}</small> @enderror

    <button type="submit">Simpan</button>
    <a href="{{ route('participants.index') }}">Batal</a>
</form>
@endsection