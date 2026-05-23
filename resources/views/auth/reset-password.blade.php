<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Inventori Klinik Gigi Daengtisia</title>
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
        .card { border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 420px; width: 100%; }
        .form-control { border-radius: 10px; padding: 0.75rem 1rem; }
        .form-control:focus { border-color: #2E8B57; box-shadow: 0 0 0 0.2rem rgba(46,139,87,0.2); }
    </style>
</head>
<body>
    <div class="card border-0">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div style="width:60px;height:60px;background:#FFC107;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:#1a1a1a;">
                    <i class="fas fa-lock"></i>
                </div>
                <h5 class="fw-bold" style="color:#1e6b3e">Reset Password</h5>
                <p class="text-muted small">Masukkan password baru Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password Baru</label>
                    <div class="input-group">
                        <input type="password" name="password" id="newPassword" class="form-control" style="border-radius:10px 0 0 10px;" required placeholder="Min. 8 karakter">
                        <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;" onclick="togglePass('newPassword','eye1')">
                            <i class="fas fa-eye" id="eye1"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="confPassword" class="form-control" style="border-radius:10px 0 0 10px;" required placeholder="Ulangi password">
                        <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;" onclick="togglePass('confPassword','eye2')">
                            <i class="fas fa-eye" id="eye2"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn w-100 text-white mb-3" style="background:#2E8B57;border-radius:10px;padding:0.75rem;">
                    <i class="fas fa-save me-2"></i>Reset Password
                </button>
                <div class="text-center">
                    <a href="{{ route('login') }}" class="small text-decoration-none" style="color:#2E8B57">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass(fieldId, eyeId) {
            const p = document.getElementById(fieldId);
            const e = document.getElementById(eyeId);
            p.type = p.type === 'password' ? 'text' : 'password';
            e.className = p.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
    </script>
</body>
</html>
