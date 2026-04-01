@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="login-page-wrapper">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-6 col-lg-4">
                
                <div class="card login-card shadow-lg border-0">
                    <div class="card-body py-4 px-5 text-center"> 
                        
                        <div class="mb-4">
                            <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -1px; font-size: 1.75rem;">COUS<span class="text-dark">MARKET</span></h2>
                            <p class="text-muted small fw-bold uppercase mb-0" style="font-size: 0.6rem;">Management System</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold text-dark opacity-75" style="font-size: 0.7rem;">EMAIL ADMIN</label>
                                <div class="input-group border rounded-pill px-3 bg-white bg-opacity-50 shadow-sm">
                                    <span class="input-group-text border-0 bg-transparent text-dark p-1"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="email" name="email" class="form-control border-0 bg-transparent py-1 text-dark" placeholder="admin@cousmarket.com" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4 text-start">
                                <label class="form-label fw-bold text-dark opacity-75" style="font-size: 0.7rem;">PASSWORD</label>
                                <div class="input-group border rounded-pill px-3 bg-white bg-opacity-50 shadow-sm">
                                    <span class="input-group-text border-0 bg-transparent text-dark p-1"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password" class="form-control border-0 bg-transparent py-1 text-dark" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark rounded-pill fw-bold shadow-lg py-2 border-0">
                                    SIGN IN <i class="bi bi-arrow-right-short ms-1"></i>
                                </button>
                            </div>
                            
                            <p class="mt-3 mb-0 text-muted" style="font-size: 0.75rem;">Lupa password? Hubungi Owner.</p>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <p class="text-white-50 small" style="font-size: 0.65rem; letter-spacing: 1px;">&copy; 2026 COUSMARKET INVENTORY PRO</p>
                </div>
                
            </div>
        </div>
    </div>
</div>

<style>
    .login-page-wrapper {
        height: 100vh;
        width: 100%;
        background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), 
                          url('{{ asset("images/cousmarket-bg.png") }}');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
    }

    /* Efek Kaca Transparan */
    .login-card {
        background: rgba(255, 255, 255, 0.4) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 30px !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-dark {
        background-color: #1a1a1a !important;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-dark:hover {
        background-color: #000000 !important;
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.4) !important;
    }

    .input-group:focus-within {
        border-color: #1a1a1a !important;
    }

    .form-control { font-size: 0.9rem; }
    .form-control:focus { box-shadow: none; }
    .navbar { display: none !important; }
    .uppercase { text-transform: uppercase; letter-spacing: 2px; }
</style>
@endsection