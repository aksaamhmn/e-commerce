@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Keranjang Belanja</h2>
    <a href="{{ route('home') }}" class="btn btn-secondary">Kembali Belanja</a>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        @if(count($cart) > 0)
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Kuantitas</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach(session('cart') as $id => $details)
                <tr>
                    <td>{{ $details['name'] }}</td>
                    <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                    <td>{{ $details['quantity'] }}</td>
                    <td>Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total Pembayaran:</th>
                    <th colspan="2" class="text-start fs-5 text-success">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
        </table>
        @else
        <div class="text-center py-5">
            <h4 class="text-muted">Keranjang belanja Anda masih kosong.</h4>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Mulai Belanja</a>
        </div>
        @endif
    </div>
</div>
@endsection