<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? APP_NAME) ?> &middot; <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-5">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <a href="<?= url('/') ?>" class="text-decoration-none">
                    <h1 class="h3 fw-bold text-dark"><i class="bi bi-journal-richtext"></i> <?= e(APP_NAME) ?></h1>
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
                    <?= $content ?>
                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                <a href="<?= url('/') ?>" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to the blog</a>
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
