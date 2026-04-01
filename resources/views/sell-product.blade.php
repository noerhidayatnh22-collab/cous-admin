<!DOCTYPE html>
<html lang="id">
<head>
    <title>Jual Kaos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Catat Penjualan: {{ $product->brand }} - {{ $product->name }}</h2>
    <p>Stok Tersedia: <strong>{{ $product->stock }}</strong></p>

    <form action="/sell/{{ $product->id }}" method="POST" class="col-md-4">
        @csrf
        <div class="mb-3">
            <label>Jumlah Terjual</label>
            <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->stock }}" required>
        </div>
        <button type="submit" class="btn btn-warning">Konfirmasi Penjualan</button>
        <a href="/" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>