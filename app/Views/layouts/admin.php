<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> &middot; <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
<?php require BASE_PATH . '/app/Views/partials/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar py-3">
            <div class="text-white-50 text-uppercase small px-3 mb-2">Admin</div>
            <?php
                $current = strtok($_SERVER['REQUEST_URI'], '?');
                $links = [
                    '/admin'            => ['Dashboard', 'speedometer2'],
                    '/admin/posts'      => ['Posts', 'file-post'],
                    '/admin/categories' => ['Categories', 'tags'],
                    '/admin/users'      => ['Users', 'people'],
                ];
            ?>
            <ul class="nav flex-column">
                <?php foreach ($links as $href => [$label, $icon]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === $href ? 'active text-white' : 'text-white-50' ?>"
                           href="<?= url($href) ?>">
                            <i class="bi bi-<?= $icon ?>"></i> <?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item mt-3">
                    <a class="nav-link text-white-50" href="<?= url('/') ?>">
                        <i class="bi bi-arrow-left"></i> Back to site
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Content -->
        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
            <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
