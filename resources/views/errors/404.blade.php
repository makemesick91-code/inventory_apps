<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-code { font-size: 8rem; font-weight: 900; color: #2E8B57; opacity: 0.15; line-height: 1; }
    </style>
</head>
<body>
    <div class="text-center p-4">
        <div class="error-code">404</div>
        <div style="margin-top:-3rem">
            <i class="fas fa-search fa-3x mb-3" style="color:#FFC107"></i>
            <h3 class="fw-bold">Halaman Tidak Ditemukan</h3>
            <p class="text-muted">Halaman yang Anda cari tidak ada atau telah dipindahkan.</p>
            <a href="{{ url()->previous() }}" class="btn me-2" style="background:#2E8B57;color:white">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-home me-1"></i>Dashboard
            </a>
        </div>
    </div>
</body>
</html>
