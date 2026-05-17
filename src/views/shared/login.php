<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg" style="width:420px; border-radius:16px; overflow:hidden;">

        <!-- Header -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg,#1a3a5c,#2563eb);">
            <i class="fas fa-book-open fa-2x mb-2"></i>
            <h5 class="mb-0 fw-bold"><?= htmlspecialchars(APP_NAME) ?></h5>
            <small class="opacity-75">AKTU | BCS-651</small>
        </div>

        <div class="card-body p-4">
            <h6 class="text-center text-muted mb-4">Sign in to your account</h6>

            <?php if ($reason === 'timeout'): ?>
                <div class="alert alert-warning py-2">
                    <i class="fas fa-clock me-1"></i> Session expired. Please log in again.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/login" autocomplete="off" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            placeholder="Enter username"
                            required autofocus
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter password"
                            required
                        >
                        <button type="button" class="btn btn-outline-secondary" id="togglePwd">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>
        </div>

        <div class="card-footer text-center text-muted small py-3 bg-white">
            <i class="fas fa-shield-alt me-1 text-success"></i>
            Secure login &bull; Sessions expire after 30 minutes of inactivity
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePwd').addEventListener('click', function () {
        const pwd = document.getElementById('password');
        const icon = this.querySelector('i');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>
</body>
</html>
