@extends('layouts.app')
@section('title', 'Daftar Produk')

@section('content')
<div class="container py-4">
    <h1 class="text-center text-info mb-4">Daftar Produk</h1>

    <a href="{{ route('products.create') }}" class="btn btn-info text-white mb-3">Tambah Produk</a>

    <table class="table table-hover align-middle mb-0">
        <thead class="table-secondary">
            <tr>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <!-- Kolom Foto -->
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex justify-content-center align-items-center" style="width:80px; height:80px;">No Img</div>
                    @endif
                </td>

                <td>{{ $product->name }}</td>
                <td>Rp{{ number_format($product->purchase_price,0,',','.') }}</td>
                <td>Rp{{ number_format($product->selling_price,0,',','.') }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
