@extends('layouts.app')

@section('title', 'Katalog Produk - E-Commerce')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Katalog Produk</h2>

    <div>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-success me-2">
            🛒 Keranjang
            <span class="badge bg-success">{{ count((array) session('cart')) }}</span>
        </a>

        @guest
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        @endguest

        @auth
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.index') }}" class="btn btn-info text-white">Dashboard Admin</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
        @endauth
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    @forelse ($products as $product)
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">Rp {{ number_format($product->price, 0, ',', '.') }}</h6>

                <p class="card-text mt-3">
                    @foreach ($product->categories as $category)
                    <span class="badge bg-secondary">{{ $category->name }}</span>
                    @endforeach
                </p>
            </div>
            <div class="card-footer bg-white border-top-0">
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success w-100">Tambah ke Keranjang</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center mt-5">
        <h4 class="text-muted">Belum ada produk yang tersedia.</h4>
    </div>
    @endforelse
</div>
@endsection