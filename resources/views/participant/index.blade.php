@extends('layouts.app')

@section('content')
<h1>Data Peserta</h1>

@if (session('success'))<p style="color:green">{{ session('success') }}</p>@endif

<form method="GET" style="margin-bottom:1rem">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / email">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <tr><th>Nama</th><th>Email</th><th>HP</th><th>Pendaftaran</th><th>Aksi</th></tr>
    @forelse ($participants as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->phone ?? '-' }}</td>
            <td>{{ $p->enrollments_count }}</td>
            <td>
                <a href="{{ route('participants.edit', $p) }}">Edit</a>
                <form method="POST" action="{{ route('participants.destroy', $p) }}" style="display:inline"
                      onsubmit="return confirm('Hapus peserta ini?')">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" align="center">Belum ada peserta.</td></tr>
    @endforelse
</table>

{{ $participants->links() }}
@endsection