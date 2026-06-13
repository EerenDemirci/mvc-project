<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body text-center p-4">
                <i class="bi bi-person-circle display-1 text-secondary"></i>
                <h2 class="h4 mt-2 mb-0"><?= e($user['username']) ?></h2>
                <p class="text-muted"><?= e($user['email']) ?></p>
                <span class="badge text-bg-<?= $user['role'] === 'admin' ? 'warning' : 'secondary' ?>">
                    <?= e(ucfirst($user['role'])) ?>
                </span>
                <p class="text-muted small mt-3 mb-0">
                    Member since <?= e(format_date($user['created_at'] ?? null)) ?>
                </p>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header fw-semibold"><i class="bi bi-key"></i> Change Password</div>
            <div class="card-body">
                <form action="<?= url('/profile/password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Confirm new password</label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    </div>
                    <button class="btn btn-primary w-100">Update password</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">My Posts <span class="text-muted fs-6">(<?= count($posts) ?>)</span></h2>
            <a href="<?= url('/posts/create') ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> New Post</a>
        </div>

        <?php if (empty($posts)): ?>
            <div class="alert alert-info">You haven't written any posts yet.</div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="card shadow-sm mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center py-2">
                        <div>
                            <a href="<?= url('/posts/' . $post['slug']) ?>" class="text-decoration-none fw-semibold">
                                <?= e($post['title']) ?>
                            </a>
                            <div class="small text-muted"><?= e(format_date($post['created_at'])) ?></div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($post['status'] === 'published'): ?>
                                <span class="badge text-bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Draft</span>
                            <?php endif; ?>
                            <a href="<?= url('/posts/' . $post['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
