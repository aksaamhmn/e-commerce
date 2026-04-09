@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h2>Edit Produk</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
            <div class="mb-4">
                <label>Kategori (Bisa pilih lebih dari satu)</label>
                <select name="categories[]" class="form-control" multiple required>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @if($product->categories->contains($category->id)) selected @endif>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection