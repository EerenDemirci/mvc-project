<h1 class="h3 mb-4">Dashboard</h1>

<div class="row g-3">
    <?php
    $cards = [
        ['Users', $userCount, 'people', 'primary', '/admin/users'],
        ['Posts', $postCount, 'file-post', 'success', '/admin/posts'],
        ['Categories', $categoryCount, 'tags', 'info', '/admin/categories'],
        ['Comments', $commentCount, 'chat-dots', 'warning', null],
    ];
    foreach ($cards as [$label, $value, $icon, $color, $link]):
    ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-<?= $color ?> bg-opacity-10 p-3 me-3">
                        <i class="bi bi-<?= $icon ?> fs-3 text-<?= $color ?>"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0"><?= (int) $value ?></div>
                        <div class="text-muted small text-uppercase"><?= $label ?></div>
                    </div>
                </div>
                <?php if ($link): ?>
                    <a href="<?= url($link) ?>" class="card-footer text-decoration-none small text-<?= $color ?>">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h2 class="h5">Quick actions</h2>
        <a href="<?= url('/posts/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> New Post</a>
        <a href="<?= url('/admin/categories/create') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus-lg"></i> New Category</a>
    </div>
</div>
