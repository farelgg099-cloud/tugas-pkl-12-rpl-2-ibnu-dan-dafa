@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-warning">
            <i class="bi bi-pencil-square"></i> Edit Transaksi
        </h2>
        <p class="text-muted">Perbarui detail transaksi sesuai kebutuhan.</p>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Produk --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Produk</label>
                            <select name="product_id" class="form-select shadow-sm" required>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                        {{ $transaction->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} — Rp {{ number_format($product->unit_price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis Transaksi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Transaksi</label>
                            <select name="type" class="form-select shadow-sm" required>
                                <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>💰 Pemasukan</option>
                                <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>📤 Pengeluaran</option>
                            </select>
                        </div>

                        {{-- Jumlah --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="quantity" value="{{ $transaction->quantity }}" min="1" class="form-control shadow-sm" required>
                        </div>

                        {{-- Tanggal --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="date" value="{{ $transaction->date }}" class="form-control shadow-sm" required>
                        </div>

                        {{-- Catatan --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="description" class="form-control shadow-sm" rows="3" placeholder="Catatan tambahan...">{{ $transaction->description }}</textarea>
                        </div>

                        {{-- Button --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('transactions.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning px-4">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
