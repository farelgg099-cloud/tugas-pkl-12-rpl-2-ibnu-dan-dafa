@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-info">Edit Produk</h1>

    {{-- Tampilkan pesan error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input 
                type="text" 
                name="name" 
                class="form-control" 
                value="{{ old('name', $product->name) }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input 
                type="number" 
                step="0.01" 
                name="purchase_price" 
                class="form-control" 
                value="{{ old('purchase_price', $product->purchase_price) }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input 
                type="number" 
                step="0.01" 
                name="selling_price" 
                class="form-control" 
                value="{{ old('selling_price', $product->selling_price) }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Gambar Produk (biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" name="image" class="form-control">
            
            @if ($product->image)
                <div class="mt-2">
                    <p>Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="Gambar Produk" 
                         width="150" 
                         class="border rounded">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-info text-white">Perbarui</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
