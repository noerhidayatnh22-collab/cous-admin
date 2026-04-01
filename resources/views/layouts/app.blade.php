<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaos Manager Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fc; color: #2b2d42; }
        .bg-primary-subtle { background-color: #eef2ff !important; }
        .bg-success-subtle { background-color: #f0fdf4 !important; }
        .bg-danger-subtle { background-color: #fef2f2 !important; }
        .icon-box { display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; }
        .uppercase { text-transform: uppercase; letter-spacing: 1px; font-size: 0.7rem; }
        .animate-pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
    </style>
</head>
<body>
    @auth
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 py-3">
            <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/" style="color: #1a1a1a;">
            <i class="bi bi-box-seam-fill me-2 text-dark"></i> 
            <span style="letter-spacing: 1px;">COUS <span class="fw-normal opacity-75">ADMIN</span></span>
            </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm rounded-pill" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>