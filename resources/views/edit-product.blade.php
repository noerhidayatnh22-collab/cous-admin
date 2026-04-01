@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                <div class="card-header bg-info text-white py-3" style="border-radius: 20px 20px 0 0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Perbarui Data Kaos</h5>
                </div>
                <div class="card-body p-4 text-center border-bottom bg-light-subtle">
                    <p class="text-muted small mb-1">Sedang Mengedit:</p>
                    <h4 class="fw-bold mb-0 text-dark">{{ $product->brand }} - {{ $product->name }}</h4>
                </div>
                <div class="card-body p-4">
                    <form action="/update/{{ $product->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold small text-muted">HARGA JUAL TERBARU</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light">Rp</span>
                                <input type="number" name="selling_price" class="form-control form-control-lg border-0 bg-light" value="{{ $product->selling_price }}" required>
                            </div>
                        </div>

                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">UPDATE STOK</label>
                                <input type="number" name="stock" class="form-control form-control-lg border-0 bg-light" value="{{ $product->stock }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">SIZE</label>
                                <input type="text" class="form-control form-control-lg border-0 bg-light" value="{{ $product->size }}" disabled>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-info text-white btn-lg fw-bold shadow-sm" style="border-radius: 12px;">
                                <i class="bi bi-check-circle-fill me-2"></i> Simpan Perubahan
                            </button>
                            <a href="/" class="btn btn-link text-muted mt-2 text-decoration-none small">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection