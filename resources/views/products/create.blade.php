@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-info">Tambah Produk Baru</h1>

    {{-- Tampilkan error validasi --}}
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

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Produk</label>
            <input 
                type="text" 
                name="name" 
                class="form-control" 
                value="{{ old('name') }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input 
                type="number" 
                step="0.01" 
                name="purchase_price" 
                class="form-control" 
                value="{{ old('purchase_price') }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input 
                type="number" 
                step="0.01" 
                name="selling_price" 
                class="form-control" 
                value="{{ old('selling_price') }}" 
                required>
        </div>

        <div class="mb-3">
            <label>Gambar Produk</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-info text-white">Simpan</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
