<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Booking Travel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .login-card .brand-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 2rem;
            color: #fff;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            font-size: 0.9rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            border-color: #818cf8;
        }

        .btn-login {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            color: #fff;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="brand-icon">
            <i class="bi bi-bus-front"></i>
        </div>
        <h4 class="text-center mb-1" style="font-weight:700; color:#1e293b;">Travel Admin</h4>
        <p class="text-center text-muted mb-4" style="font-size:0.85rem;">Masuk ke panel admin booking travel</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:0.85rem;">
                <i class="bi bi-exclamation-circle me-1"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 px-3" style="border-radius:10px; font-size:0.85rem;">
                <i class="bi bi-check-circle me-1"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:0.85rem;">
                <ul class="mb-0 ps-3">
                    <?php foreach (session()->getFlashdata('errors') as $e): ?>
                        <li>
                            <?= esc($e) ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="/login" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" style="font-weight:500; font-size:0.85rem;">Username</label>
                <div class="input-group">
                    <span class="input-group-text"
                        style="border-radius:10px 0 0 10px; border:1.5px solid #e2e8f0; border-right:0; background:#f8fafc;">
                        <i class="bi bi-person text-muted"></i>
                    </span>
                    <input type="text" name="username" class="form-control"
                        style="border-left:0; border-radius:0 10px 10px 0;" placeholder="Masukkan username"
                        value="<?= old('username') ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:500; font-size:0.85rem;">Password</label>
                <div class="input-group">
                    <span class="input-group-text"
                        style="border-radius:10px 0 0 10px; border:1.5px solid #e2e8f0; border-right:0; background:#f8fafc;">
                        <i class="bi bi-lock text-muted"></i>
                    </span>
                    <input type="password" name="password" class="form-control"
                        style="border-left:0; border-radius:0 10px 10px 0;" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
        </form>
    </div>
</body>

</html>