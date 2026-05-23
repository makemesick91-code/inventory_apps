<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventori Klinik Gigi Daengtisia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e6b3e 0%, #2E8B57 50%, #4aab77 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-header {
            background: linear-gradient(135deg, #FFC107, #ff9800);
            padding: 2rem;
            text-align: center;
        }
        .login-header .icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
        }
        .login-body { padding: 2rem; background: #fff; }
        .form-control { border-radius: 10px; padding: 0.75rem 1rem; }
        .form-control:focus { border-color: #2E8B57; box-shadow: 0 0 0 0.2rem rgba(46,139,87,0.2); }
        .btn-login { background: linear-gradient(135deg, #2E8B57, #1e6b3e); border: none; border-radius: 10px; padding: 0.75rem; font-weight: 600; }
        .btn-login:hover { opacity: 0.9; }
        .input-group-text { border-radius: 10px 0 0 10px; background: #f8f9fa; }
        .input-group .form-control { border-radius: 0; }
        .input-group .btn { border-radius: 0 10px 10px 0; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="icon"><i class="fas fa-tooth"></i></div>
            <h4 class="text-white fw-bold mb-1">Inventori</h4>
            <p class="text-white opacity-75 small mb-0">Klinik Gigi Daengtisia</p>
        </div>
        <div class="login-body">
            <h5 class="fw-bold mb-1" style="color:#1e6b3e">Selamat Datang!</h5>
            <p class="text-muted small mb-4">Masuk ke sistem inventori klinik</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               placeholder="email@klinik.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePass()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small" style="color:#2E8B57">Lupa password?</a>
                </div>
                <button type="submit" class="btn btn-login btn-primary w-100 text-white">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>
        </div>
        <div class="text-center py-3" style="background:#f8f9fa">
            <small class="text-muted">&copy; {{ date('Y') }} Klinik Gigi Daengtisia</small>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass() {
            const p = document.getElementById('password');
            const e = document.getElementById('eyeIcon');
            p.type = p.type === 'password' ? 'text' : 'password';
            e.className = p.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
    </script>
</body>
</html>
