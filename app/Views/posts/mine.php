<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-collection"></i> My Posts</h1>
    <a href="<?= url('/posts/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Post</a>
</div>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">You haven't written any posts yet. <a href="<?= url('/posts/create') ?>">Write your first one!</a></div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td>
                            <a href="<?= url('/posts/' . $post['slug']) ?>" class="text-decoration-none fw-semibold">
                                <?= e($post['title']) ?>
                            </a>
                        </td>
                        <td><?= e($post['category_name'] ?? '—') ?></td>
                        <td>
                            <?php if ($post['status'] === 'published'): ?>
                                <span class="badge text-bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= e(format_date($post['created_at'])) ?></td>
                        <td class="text-end">
                            <a href="<?= url('/posts/' . $post['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?= url('/posts/' . $post['id'] . '/delete') ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Delete this post?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
