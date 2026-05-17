<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 Forbidden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center">
        <div style="font-size:5rem;">🔒</div>
        <h1 class="display-4 fw-bold text-danger">403</h1>
        <p class="text-muted">Access Denied. You don't have permission to view this page.</p>
        <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/dashboard" class="btn btn-primary">
            Go to Dashboard
        </a>
    </div>
</body>
</html>
