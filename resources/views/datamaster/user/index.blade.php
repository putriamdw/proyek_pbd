@extends('layouts.main')
@section('title','Data User')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1>Data User</h1>

    <div class="filter-action-bar mb-3">
        <div></div>
        <div>
            <a href="{{ route('datamaster.user.create') }}" class="btn-tambah">+ Tambah User</a>
        </div>
    </div>

    <table class="my-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($user as $i => $u)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->nama_role ?? '-' }}</td>
                <td>
                    <a class="btn btn-info" href="{{ route('datamaster.user.show', $u->iduser) }}">Detail</a>
                    <a class="btn btn-warning" href="{{ route('datamaster.user.edit', $u->iduser) }}">Edit</a>
                    <form action="{{ route('datamaster.user.destroy', $u->iduser) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Data kosong</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
