@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
<div class="container py-4">

    {{-- Ringkasan Keuangan --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-white bg-success h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h5 class="card-title">Total Pemasukan</h5>
                    <h3 class="fw-bold">Rp{{ number_format($income, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-white bg-danger h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h5 class="card-title">Total Pengeluaran</h5>
                    <h3 class="fw-bold">Rp{{ number_format($expense, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-white bg-info h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h5 class="card-title">Saldo Akhir</h5>
                    <h3 class="fw-bold">Rp{{ number_format($balance, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Keuangan + Kalkulator --}}
    <div class="row g-4">
        {{-- Grafik --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-header bg-light fw-bold">
                    Grafik Pemasukan vs Pengeluaran (per Bulan)
                </div>
                <div class="card-body">
                    <canvas id="financeChart" height="200"></canvas>
                </div>
            </div>
        </div>

        {{-- Kalkulator --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-3 h-100 d-flex flex-column">
                <div class="card-header bg-info text-white text-center">
                    <h5 class="mb-0"><i class="bi bi-calculator"></i> Kalkulator</h5>
                </div>
                <div class="card-body flex-grow-1 d-flex flex-column">
                    <input type="text" id="calc-display" class="form-control text-end mb-3" placeholder="0" readonly>
                    <div class="d-grid gap-2 mt-auto">
                        @php
                            $buttons = [
                                ['7','8','9','/'],
                                ['4','5','6','*'],
                                ['1','2','3','-'],
                                ['C','0','=','+']
                            ];
                        @endphp
                        @foreach($buttons as $row)
                            <div class="row g-2 mb-2">
                                @foreach($row as $btn)
                                    @php
                                        $btnClass = match($btn) {
                                            'C' => 'btn-danger',
                                            '=' => 'btn-success',
                                            '+','-','*','/' => 'btn-warning',
                                            default => 'btn-light'
                                        };
                                        $btnAction = match($btn) {
                                            'C' => 'clearCalc()',
                                            '=' => 'calculateCalc()',
                                            default => "appendCalc('$btn')"
                                        };
                                    @endphp
                                    <div class="col">
                                        <button class="btn {{ $btnClass }} w-100" onclick="{{ $btnAction }}">{{ $btn }}</button>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('financeChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($months),
        datasets: [
            {
                label: 'Pemasukan',
                data: @json($incomes),
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Pengeluaran',
                data: @json($expenses),
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        }
    }
});
</script>
<script>
let calcDisplay = document.getElementById('calc-display');
function appendCalc(value) { if(calcDisplay.value==="0"||calcDisplay.value==="Error") calcDisplay.value=""; calcDisplay.value+=value; }
function clearCalc() { calcDisplay.value="0"; }
function calculateCalc() { try{ calcDisplay.value=eval(calcDisplay.value)||"0"; }catch{calcDisplay.value="Error";} }
</script>
@endpush
