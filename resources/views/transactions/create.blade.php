@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="container mt-4">
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Tambah Transaksi</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                @csrf

                <div class="mb-3">
                    <label for="product_id" class="form-label">Produk</label>
                    <select name="product_id" id="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                data-purchase="{{ $product->purchase_price }}"
                                data-selling="{{ $product->selling_price }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Jenis Transaksi</label>
<select name="type" id="type" class="form-select" required>
    <option value="">-- Pilih Jenis --</option>
    <option value="income">Penjualan Produk (Pemasukan)</option>
    <option value="expense">Pembelian Produk (Pengeluaran)</option>
</select>


                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Total Harga (Rp)</label>
                    <input type="text" id="amount" name="amount" class="form-control bg-light" readonly>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="date" name="date" id="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Keterangan</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-info text-white">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const productSelect = document.getElementById('product_id');
    const typeSelect = document.getElementById('type');
    const qtyInput = document.getElementById('quantity');
    const amountInput = document.getElementById('amount');

    function updateAmount() {
        const selectedProduct = productSelect.options[productSelect.selectedIndex];
        const type = typeSelect.value;
        const qty = parseFloat(qtyInput.value) || 0;

        if (!selectedProduct || !type) {
            amountInput.value = '';
            return;
        }

        let price = 0;

        // ✅ Sesuaikan enum MySQL
        if (type === 'expense') {
            // Pengeluaran (barang masuk → pakai harga beli)
            price = parseFloat(selectedProduct.dataset.purchase || 0);
        } else if (type === 'income') {
            // Pemasukan (barang keluar → pakai harga jual)
            price = parseFloat(selectedProduct.dataset.selling || 0);
        }

        const total = price * qty;
        amountInput.value = total ? total.toLocaleString('id-ID') : '';
    }

    productSelect.addEventListener('change', updateAmount);
    typeSelect.addEventListener('change', updateAmount);
    qtyInput.addEventListener('input', updateAmount);
});
</script>
@endsection
