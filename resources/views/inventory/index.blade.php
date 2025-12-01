@extends('layouts.app')

@section('content')
<div class="card card-pink shadow-pink p-4">
    <h2 class="mb-3">Daftar Produk</h2>

    <a href="{{ route('inventory.create') }}" class="btn btn-pink mb-3">Tambah Produk</a>

    <table class="table table-striped table-bordered">
        <thead class="table-pink">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->nama }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td>{{ $product->stok }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-warning">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
