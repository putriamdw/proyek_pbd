@extends('layouts.main')
@section('title','Data Role')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1>Data Role</h1>

    <div class="filter-action-bar mb-3">
        <div></div>
        <div>
            <a href="{{ route('datamaster.role.create') }}" class="btn-tambah">+ Tambah Role</a>
        </div>
    </div>

    <table class="my-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($role as $i => $r)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $r->nama_role }}</td>
                <td>
                    <a class="btn btn-info" href="{{ route('datamaster.role.show', $r->idrole) }}">Detail</a>
                    <a class="btn btn-warning" href="{{ route('datamaster.role.edit', $r->idrole) }}">Edit</a>
                    <form action="{{ route('datamaster.role.destroy', $r->idrole) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Data Role Kosong</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
