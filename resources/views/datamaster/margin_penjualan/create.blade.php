@extends('layouts.main')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">Tambah Margin Penjualan</h3>
    <form action="{{ route('datamaster.margin_penjualan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Margin (%)</label>
            <input type="number" step="0.01" name="persen" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kasir</label>
            <select name="iduser" class="form-control" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $u)
                    <option value="{{ $u->iduser }}">{{ $u->username }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-buttons mt-3">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('datamaster.margin_penjualan.index') }}" class="btn btn-secondary btn-sm mb-3">← Kembali</a>
        </div>
    </form>

</div>
@endsection
