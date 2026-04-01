@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="laporan-wrapper">
    <div class="container py-5">
        
        <div class="row align-items-end mb-5">
            <div class="col-md-6">
                <h1 class="fw-bold text-white mb-1">Financial Report</h1>
                <p class="text-white-50 small mb-0"><i class="bi bi-calendar-check me-2"></i> Performa Penjualan COUSMARKET</p>
            </div>
            <div class="col-md-6 text-md-end mt-4 mt-md-0">
                <a href="/" class="btn btn-glass-dark px-4 fw-bold text-white">
                    <i class="bi bi-house-door me-1"></i> DASHBOARD
                </a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card card-glass p-4 border-0">
                    <small class="text-white-50 fw-bold ls-2 uppercase">TOTAL OMZET</small>
                    <div class="d-flex align-items-center mt-3">
                        <div class="icon-box bg-white bg-opacity-10 me-3">
                            <i class="bi bi-cash-stack fs-3 text-white"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-0">Rp {{ number_format($total_omzet, 0, ',', '.') }}</h2>
                    </div>
                    <p class="text-white-50 small mt-3 mb-0">Total uang kotor masuk dari penjualan.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-glass p-4 border-start border-success border-5">
                    <small class="text-success fw-bold ls-2 uppercase">LABA BERSIH (PROFIT)</small>
                    <div class="d-flex align-items-center mt-3">
                        <div class="icon-box bg-success bg-opacity-20 me-3">
                            <i class="bi bi-graph-up-arrow fs-3 text-success"></i>
                        </div>
                        <h2 class="fw-bold text-success mb-0">Rp {{ number_format($total_laba, 0, ',', '.') }}</h2>
                    </div>
                    <p class="text-white-50 small mt-3 mb-0">Keuntungan murni setelah dipotong modal.</p>
                </div>
            </div>
        </div>

        <div class="card card-glass-table border-0 shadow-lg overflow-hidden">
            <div class="card-header bg-white bg-opacity-10 py-3 border-0 d-flex justify-content-between">
                <h5 class="fw-bold text-white m-0">Riwayat Transaksi</h5>
                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3">Real-time Data</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-white">
                    <thead class="bg-black bg-opacity-30">
                        <tr class="text-white-50 small">
                            <th class="ps-4 py-3 border-0">WAKTU</th>
                            <th class="py-3 border-0">PRODUK</th>
                            <th class="py-3 border-0 text-center">QTY</th>
                            <th class="py-3 border-0">TOTAL JUAL</th>
                            <th class="py-3 text-end pe-4 border-0 text-success">KEUNTUNGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                        <tr class="border-white border-opacity-10">
                            <td class="ps-4 text-white-50">
                                <small class="d-block">{{ $t->created_at->format('d M Y') }}</small>
                                <small class="fw-bold">{{ $t->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <div class="fw-bold text-white">{{ $t->product->name }}</div>
                                <span class="badge bg-white bg-opacity-10 text-white-50 small border border-white border-opacity-10 px-2 py-1">{{ $t->product->brand }} - {{ $t->product->size }}</span>
                            </td>
                            <td class="text-center fw-bold">{{ $t->quantity }} <small class="opacity-50">pcs</small></td>
                            <td class="fw-bold text-white-50">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                            <td class="pe-4 text-end fw-bold text-success">
                                + Rp {{ number_format($t->total_profit, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 opacity-50">Belum ada transaksi masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<style>
    /* 1. Laporan Wrapper (Konsisten dengan Dashboard) */
    .laporan-wrapper {
        min-height: 100vh;
        width: 100%;
        background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.7)), 
                          url('{{ asset("images/cousmarket-bg.png") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* 2. Financial Glass Cards */
    .card-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 25px !important;
    }

    .card-glass-table {
        background: rgba(0, 0, 0, 0.4) !important;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 25px !important;
    }

    /* 3. Icons & Buttons */
    .icon-box {
        width: 55px; height: 55px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 15px;
    }

    .btn-glass-dark {
        background: rgba(255,255,255, 0.1) !important;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,255,255, 0.2);
        border-radius: 12px;
        transition: 0.3s;
    }
    .btn-glass-dark:hover { background: rgba(255,255,255, 0.2) !important; transform: translateY(-2px); }

    /* Utility */
    .ls-2 { letter-spacing: 2px; }
    .uppercase { text-transform: uppercase; font-size: 0.7rem; }
    .table-hover tbody tr:hover { background: rgba(255,255,255, 0.03); }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
</style>
@endsection