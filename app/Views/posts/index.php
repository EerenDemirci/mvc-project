<div class="row g-4">
    <!-- Sidebar -->
    <div class="col-lg-3 order-lg-2">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold"><i class="bi bi-tags"></i> Categories</div>
            <div class="list-group list-group-flush">
                <a href="<?= url('/') ?>"
                   class="list-group-item list-group-item-action d-flex justify-content-between <?= empty($activeCategory) ? 'active' : '' ?>">
                    All posts
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= url('/category/' . $cat['slug']) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (!empty($activeCategory) && $activeCategory['id'] === $cat['id']) ? 'active' : '' ?>">
                        <?= e($cat['name']) ?>
                        <span class="badge bg-secondary rounded-pill"><?= (int) $cat['post_count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Post list -->
    <div class="col-lg-9 order-lg-1">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0"><?= e($title) ?></h1>
            <span class="text-muted small"><?= (int) $total ?> post<?= $total === 1 ? '' : 's' ?></span>
        </div>

        <?php if (!empty($search)): ?>
            <p class="text-muted">
                Search results for &ldquo;<strong><?= e($search) ?></strong>&rdquo;.
                <a href="<?= url('/') ?>">Clear</a>
            </p>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="alert alert-info">No posts found.</div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <article class="card shadow-sm mb-3">
                    <div class="card-body">
                        <?php if (!empty($post['category_name'])): ?>
                            <a href="<?= url('/category/' . $post['category_slug']) ?>"
                               class="badge text-bg-primary text-decoration-none mb-2"><?= e($post['category_name']) ?></a>
                        <?php endif; ?>
                        <h2 class="h4 card-title">
                            <a class="text-decoration-none text-dark stretched-link"
                               href="<?= url('/posts/' . $post['slug']) ?>"><?= e($post['title']) ?></a>
                        </h2>
                        <p class="card-text text-secondary">
                            <?= e($post['excerpt'] ?: excerpt($post['content'])) ?>
                        </p>
                        <div class="text-muted small">
                            <i class="bi bi-person"></i> <?= e($post['author_name']) ?>
                            &middot; <i class="bi bi-calendar3"></i> <?= e(format_date($post['created_at'])) ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

            <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
