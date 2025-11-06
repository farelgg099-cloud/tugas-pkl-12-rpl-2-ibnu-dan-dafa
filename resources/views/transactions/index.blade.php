@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-info">
            📝 Daftar Transaksi
        </h2>
        <a href="{{ route('transactions.create') }}" class="btn btn-info shadow-sm text-white">
            <i class="bi bi-plus-circle text-white"></i> Tambah Transaksi
        </a>
    </div>

    {{-- Filter Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('transactions.index') }}" class="row g-3">

                {{-- Tanggal Dari --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control shadow-sm">
                </div>

                {{-- Tanggal Sampai --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control shadow-sm">
                </div>

                {{-- Produk --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Produk</label>
                    <select name="product_id" class="form-select shadow-sm">
                        <option value="">Semua Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Jenis Transaksi --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Transaksi</label>
                    <select name="type" class="form-select shadow-sm">
                        <option value="">Semua</option>
                        <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>💰 Pemasukan</option>
                        <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>📤 Pengeluaran</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-info text-white shadow-sm">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary shadow-sm">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td class="text-center">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</td>
                                <td class="text-center">
                                    @if($trx->type === 'income')
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="bi bi-arrow-down-circle"></i> Pemasukan
                                        </span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">
                                            <i class="bi bi-arrow-up-circle"></i> Pengeluaran
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $trx->product->name ?? '-' }}</td>
                                <td class="text-center fw-bold">{{ $trx->quantity }}</td>
                                <td class="fw-bold text-center">
                                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center">{{ $trx->description ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('transactions.edit', $trx->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection
