@extends('layouts.app')

@section('content')
<div class="card card-pink shadow-pink p-4">
    <h3 class="mb-3">Tambah Produk</h3>

    <form>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" class="form-control">
        </div>

        <button class="btn btn-pink">Simpan</button>
    </form>
</div>
@endsection
