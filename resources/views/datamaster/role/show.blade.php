@extends('layouts.main')

@section('title', 'Detail Role')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detail Role</h1>

    @if($role)
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $role->idrole }}</td>
            </tr>
            <tr>
                <th>Nama Role</th>
                <td>{{ $role->nama_role }}</td>
            </tr>
        </table>

        <div class="form-buttons mt-3">
            <a class="btn btn-secondary" href="{{ route('datamaster.role.index') }}">Kembali</a>
            <a class="btn btn-warning" href="{{ route('datamaster.role.edit', $role->idrole) }}">Edit</a>
        </div>
    @else
        <div class="alert alert-warning">
            Role tidak ditemukan.
        </div>
        <a class="btn btn-secondary" href="{{ route('datamaster.role.index') }}">Kembali</a>
    @endif
</div>
@endsection
