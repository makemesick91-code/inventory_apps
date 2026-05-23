<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Inventori Klinik Gigi Daengtisia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e6b3e, #2E8B57, #4aab77);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card { border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 420px; width: 100%; }
        .form-control { border-radius: 10px; padding: 0.75rem 1rem; }
        .form-control:focus { border-color: #2E8B57; box-shadow: 0 0 0 0.2rem rgba(46,139,87,0.2); }
    </style>
</head>
<body>
    <div class="card border-0">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div style="width:60px;height:60px;background:#2E8B57;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:white;">
                    <i class="fas fa-key"></i>
                </div>
                <h5 class="fw-bold" style="color:#1e6b3e">Lupa Password</h5>
                <p class="text-muted small">Masukkan email Anda untuk menerima link reset password</p>
            </div>

            @if(session('status'))
                <div class="alert alert-success py-2 small">
                    <i class="fas fa-check-circle me-1"></i>{{ session('status') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:10px 0 0 10px;background:#f8f9fa;">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <input type="email" name="email" class="form-control" style="border-radius:0 10px 10px 0;"
                               placeholder="email@klinik.com" required value="{{ old('email') }}">
                    </div>
                </div>
                <button type="submit" class="btn w-100 text-white mb-3" style="background:#2E8B57;border-radius:10px;padding:0.75rem;">
                    <i class="fas fa-paper-plane me-2"></i>Kirim Link Reset
                </button>
                <div class="text-center">
                    <a href="{{ route('login') }}" class="small text-decoration-none" style="color:#2E8B57">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
        <div class="text-center py-3" style="background:#f8f9fa">
            <small class="text-muted">&copy; {{ date('Y') }} Klinik Gigi Daengtisia</small>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
