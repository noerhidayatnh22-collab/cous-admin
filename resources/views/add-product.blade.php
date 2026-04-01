@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="form-wrapper">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                
                <div class="mb-4">
                    <a href="/" class="text-white text-decoration-none opacity-50 hover-opacity-100 transition">
                        <i class="bi bi-arrow-left-short fs-4"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card card-glass shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <h2 class="fw-bold text-white mb-1">STOK<span class="opacity-50">BARU</span></h2>
                            <p class="text-white-50 small uppercase ls-2">Input Inventaris Cousmarket</p>
                        </div>

                        <form action="/store" method="POST">
                            @csrf
                            
                            <div class="row g-3 mb-4">
                                <div class="col-6 text-start">
                                    <label class="form-label small fw-bold text-white-50">BRAND</label>
                                    <input type="text" name="brand" class="form-control glass-input" placeholder="Adidas / Nike" required>
                                </div>
                                <div class="col-6 text-start">
                                    <label class="form-label small fw-bold text-white-50">SIZE</label>
                                    <select name="size" class="form-select glass-input" required>
                                        <option value="S">S</option>
                                        <option value="M" selected>M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4 text-start">
                                <label class="form-label small fw-bold text-white-50">NAMA MODEL / ARTIKEL</label>
                                <input type="text" name="name" class="form-control glass-input" placeholder="Contoh: Tapped Trefoil Black" required>
                            </div>

                            <div class="mb-4 text-start">
                                <label class="form-label small fw-bold text-white-50">JUMLAH STOK (PCS)</label>
                                <input type="number" name="stock" class="form-control glass-input text-center fs-4 fw-bold" placeholder="0" required>
                            </div>

                            <hr class="border-white opacity-10 my-4">

                            <div class="row g-3 mb-5">
                                <div class="col-6 text-start">
                                    <label class="form-label small fw-bold text-danger opacity-75">HARGA MODAL</label>
                                    <div class="input-group bg-white bg-opacity-10 rounded-3">
                                        <span class="input-group-text border-0 bg-transparent text-white-50">Rp</span>
                                        <input type="number" name="buying_price" class="form-control border-0 bg-transparent text-white" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-6 text-start">
                                    <label class="form-label small fw-bold text-success opacity-75">HARGA JUAL</label>
                                    <div class="input-group bg-white bg-opacity-10 rounded-3">
                                        <span class="input-group-text border-0 bg-transparent text-white-50">Rp</span>
                                        <input type="number" name="selling_price" class="form-control border-0 bg-transparent text-white" placeholder="0" required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-black-premium btn-lg py-3 fw-bold shadow-lg">
                                    SIMPAN KE INVENTARIS <i class="bi bi-cloud-arrow-up-fill ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* 1. Background Wrapper: Konsisten dengan Login & Dashboard */
    .form-wrapper {
        min-height: 100vh;
        width: 100%;
        background-image: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.6)), 
                          url('{{ asset("images/cousmarket-bg.png") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* 2. Glassmorphism Card */
    .card-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 30px !important;
    }

    /* 3. Input Glass Styles */
    .glass-input {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 12px !important;
        padding: 10px 15px;
    }
    .glass-input:focus {
        background: rgba(255, 255, 255, 0.15) !important;
        border-color: #ffffff !important;
        box-shadow: 0 0 15px rgba(255,255,255,0.1);
    }
    .glass-input::placeholder { color: rgba(255,255,255,0.3); }
    
    /* 4. Tombol Black Premium (Senada dengan Login) */
    .btn-black-premium {
        background-color: #1a1a1a !important;
        color: white !important;
        border-radius: 15px;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .btn-black-premium:hover {
        background-color: #000000 !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.5);
    }

    /* Utility */
    .uppercase { text-transform: uppercase; }
    .ls-2 { letter-spacing: 2px; }
    .hover-opacity-100:hover { opacity: 1 !important; }
    .transition { transition: 0.3s; }
    
    /* Custom Select Icon Color */
    .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='white' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); }
</style>
@endsection