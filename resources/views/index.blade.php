<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="dashboard-wrapper">
    <div class="container py-5">
        
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h1 class="fw-bold text-white mb-1">
                COUS<span style="color: #ffffff; opacity: 0.6;">MANAGER</span>
                </h1>
                <p class="text-white-50 small mb-0"><i class="bi bi-circle-fill text-success me-2 small"></i> Sistem Inventaris COUSMARKET Aktif</p>
            </div>
            <div class="col-md-6 text-md-end mt-4 mt-md-0">
                <a href="/add" class="btn btn-glass-primary px-4 fw-bold me-2">
                    <i class="bi bi-plus-lg me-1"></i> TAMBAH STOK
                </a>
                <a href="/laporan" class="btn btn-glass-dark px-4 fw-bold text-white">
                    <i class="bi bi-graph-up-arrow me-1"></i> CEK LABA
                </a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-glass text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 fw-bold uppercase ls-2">TOTAL MODEL</small>
                            <h2 class="fw-bold mb-0 mt-2">{{ $products->count() }} <span class="fs-6 fw-normal opacity-50">Artikels</span></h2>
                        </div>
                        <div class="icon-circle bg-white bg-opacity-10">
                            <i class="bi bi-layers-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass text-white p-4 border-start border-success border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 fw-bold uppercase ls-2">TOTAL STOK</small>
                            <h2 class="fw-bold mb-0 mt-2 text-success">{{ $products->sum('stock') }} <span class="fs-6 fw-normal opacity-50 text-white">Pcs</span></h2>
                        </div>
                        <div class="icon-circle bg-success bg-opacity-20">
                            <i class="bi bi-box-seam-fill fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass text-white p-4 border-start border-danger border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 fw-bold uppercase ls-2">STOK KRITIS</small>
                            <h2 class="fw-bold mb-0 mt-2 text-danger">{{ $products->where('stock', '<=', 3)->count() }} <span class="fs-6 fw-normal opacity-50 text-white">Item</span></h2>
                        </div>
                        <div class="icon-circle bg-danger bg-opacity-20 animate-pulse">
                            <i class="bi bi-exclamation-triangle-fill fs-3 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-glass-table border-0 shadow-lg overflow-hidden">
            <div class="card-header bg-white bg-opacity-10 py-3 border-0">
                <h5 class="fw-bold text-white m-0"><i class="bi bi-layout-text-sidebar-reverse me-2"></i> Katalog Produk</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-white">
                    <thead class="bg-black bg-opacity-20">
                        <tr class="text-white-50 small">
                            <th class="ps-4 py-3 border-0">DETAIL KAOS</th>
                            <th class="py-3 border-0">SIZE</th>
                            <th class="py-3 border-0">HARGA</th>
                            <th class="py-3 border-0">STOK</th>
                            <th class="py-3 text-center pe-4 border-0">KONTROL</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        @foreach($products as $p)
                        <tr class="border-white border-opacity-10">
                            <td class="ps-4">
                            <div class="fw-bold fs-5 text-black" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                             {{ $p->name }}
                            </div>
    
                            <span class="badge bg-dark bg-opacity-50 text-white border border-secondary px-2 py-1 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <i class="bi bi-tag-fill me-1 opacity-50"></i> {{ strtoupper($p->brand) }}
                            </span>
                            </td>
                            <td>
                            <div class="fw-bold rounded-3 d-inline-block px-3 py-1 bg-black bg-opacity-40 text-white border border-white border-opacity-25 shadow-sm" style="font-size: 0.85rem;">
                            {{ $p->size }}
                            </div>
                            </td>
                            <td>
                                <div class="fw-bold">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</div>
                                <small class="text-white-50 italic fs-xs">Modal: Rp {{ number_format($p->buying_price, 0, ',', '.') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-3 bg-white bg-opacity-10" style="height: 6px; width: 60px;">
                                        <div class="progress-bar {{ $p->stock <= 3 ? 'bg-danger' : 'bg-success' }}" style="width: {{ ($p->stock / 20) * 100 }}%"></div>
                                    </div>
                                    <span class="fw-bold {{ $p->stock <= 3 ? 'text-danger animate-pulse' : '' }}">{{ $p->stock }} <small class="fw-normal opacity-50">pcs</small></span>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group btn-group-glass">
                                    <a href="/sell/{{ $p->id }}" class="btn btn-warning fw-bold text-dark px-3 py-2 border-0">JUAL</a>
                                    <a href="/edit/{{ $p->id }}" class="btn btn-white bg-opacity-10 text-white px-3 border-start border-white border-opacity-10"><i class="bi bi-pencil-square"></i></a>
                                    <form action="/product/{{ $p->id }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-white bg-opacity-10 text-danger px-3 border-start border-white border-opacity-10" onclick="return confirm('Hapus?')"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* 1. Dashboard Wrapper: Gunakan Background COUSMARKET lagi */
    .dashboard-wrapper {
        min-height: 100vh;
        width: 100%;
        background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.7)), 
                          url('{{ asset("images/cousmarket-bg.png") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* 2. Glassmorphism Design */
    .card-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 24px !important;
        transition: 0.3s ease;
    }
    .card-glass:hover { transform: translateY(-5px); background: rgba(255,255,255, 0.08) !important; }

    .card-glass-table {
        background: rgba(0, 0, 0, 0.3) !important;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 24px !important;
    }

    /* 3. Button Glass Styles */
    .btn-glass-primary {
        background: #ffffff !important;
        color: #000000 !important;
        border-radius: 12px;
        transition: 0.3s;
    }
    .btn-glass-primary:hover { transform: scale(1.05); box-shadow: 0 0 20px rgba(255,255,255,0.4); }

    .btn-glass-dark {
        background: rgba(255,255,255, 0.1) !important;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,255,255, 0.2);
        border-radius: 12px;
    }

    .icon-