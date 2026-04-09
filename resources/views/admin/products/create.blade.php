@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<h2>Tambah Produk Baru</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>Kategori (Bisa pilih lebih dari satu dengan menahan tombol Ctrl/Cmd)</label>
                <select name="categories[]" class="form-control" multiple required>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection