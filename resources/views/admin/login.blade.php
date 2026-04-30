<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - {{ setting('site_name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tambah: Cloudflare Turnstile -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #003d80, #0056b3, #1a73e8);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.2);
            width: 100%; max-width: 420px; overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #003d80, #0056b3);
            padding: 30px; text-align: center;
        }
        .login-header img { height: 65px; margin-bottom: 10px; }
        .login-header h4 { color: #fff; font-size: 16px; margin: 0; font-weight: 600; }
        .login-header small { color: rgba(255,255,255,.7); font-size: 12px; }
        .login-body { padding: 30px; }
        .form-label { font-size: 13px; font-weight: 600; color: #555; }
        .form-control { font-size: 14px; border-radius: 8px; padding: 10px 14px; }
        .btn-login { background: linear-gradient(135deg, #003d80, #0056b3); border: none; color: #fff; border-radius: 8px; padding: 12px; font-weight: 600; width: 100%; }
        .btn-login:hover { background: linear-gradient(135deg, #002d60, #004090); color: #fff; }
        .input-group-text { border-radius: 0 8px 8px 0; background: #f8f9fa; }

        /* Tambah: biar widget Turnstile center */
        .cf-turnstile { display: flex; justify-content: center; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('images/logo/logo.png') }}" alt="Logo">
            <h4>CMS Admin Panel</h4>
            <small>{{ setting('site_name') }}</small>
        </div>
        <div class="login-body">
            @if($errors->any())
            <div class="alert alert-danger alert-sm" style="font-size:13px;">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;background:#f8f9fa;"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="admin@sekolah.sch.id"
                            value="{{ old('email') }}" required style="border-radius:0 8px 8px 0;">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;background:#f8f9fa;"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••"
                            required style="border-radius:0 8px 8px 0;">
                    </div>
                </div>

                <!-- Tambah: widget Turnstile -->
                <div class="mb-3">
                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                    @error('cf-turnstile-response')
                        <div class="text-danger mt-1" style="font-size:12px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}" style="font-size:12px;color:#888;text-decoration:none;">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Website
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
