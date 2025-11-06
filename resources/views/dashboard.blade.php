@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Banner Selamat Datang -->
    <div class="card bg-info shadow-sm text-white border-0 rounded-3 mb-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between p-4">
            <div>
                <h3 class="fw-bold mb-2">Selamat Datang, {{ auth()->user()->name ?? 'User' }}!</h3>
                <p class="mb-0">Semoga harimu menyenangkan dan produktif. Berikut ringkasan data terbaru di dashboardmu.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <i class="bi bi-droplet-half display-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <!-- Statistik Penjualan -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Statistik Penjualan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <div class="card bg-info text-white shadow-sm border-0 text-center p-3 h-100 d-flex flex-column justify-content-center">
                                <h6>Total Transaksi</h6>
                                <h4 class="fw-bold">{{ $totalTransactions }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-info text-white shadow-sm border-0 text-center p-3 h-100 d-flex flex-column justify-content-center">
                                <h6>Total Pemasukan</h6>
                                <h4 class="fw-bold">Rp{{ number_format($income,0,',','.') }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-info text-white shadow-sm border-0 text-center p-3 h-100 d-flex flex-column justify-content-center">
                                <h6>Total Pengeluaran</h6>
                                <h4 class="fw-bold">Rp{{ number_format($expense,0,',','.') }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-info text-white shadow-sm border-0 text-center p-3 h-100 d-flex flex-column justify-content-center">
                                <h6>Total Produk Terjual</h6>
                                <h4 class="fw-bold">{{ $totalProductsSold }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                <span>📝 Transaksi Terbaru</span>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-light">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th style="width: 12%;">Tanggal</th>
                                <th style="width: 12%;">Jenis</th>
                                <th style="width: 20%;">Produk</th>
                                <th style="width: 12%;">Jumlah</th>
                                <th style="width: 18%;">Harga</th>
                                <th style="width: 26%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td class="text-center fw-semibold">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $trx->type === 'income' ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                            <i class="bi {{ $trx->type === 'income' ? 'bi-arrow-down-circle' : 'bi-arrow-up-circle' }}"></i>
                                            {{ $trx->type === 'income' ? 'Pemasukan' : 'Pengluaran' }}
                                        </span>
                                    </td>
                                    <td class="text-center"><i class="bi bi-box-seam text-primary"></i> {{ $trx->product->name ?? '-' }}</td>
                                    <td class="text-center fw-bold">{{ $trx->quantity }}</td>
                                    <td class="fw-bold text-center">Rp{{ number_format($trx->amount,0,',','.') }}</td>
                                    <td class="text-muted text-center">{{ $trx->description ?? '-' }}</td>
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
        </div>
    </div>
</div>
@endsection