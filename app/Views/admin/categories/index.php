<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Manage Categories</h1>
    <a href="<?= url('/admin/categories/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Category</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Published posts</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td class="fw-semibold"><?= e($cat['name']) ?></td>
                    <td><code><?= e($cat['slug']) ?></code></td>
                    <td><span class="badge bg-secondary"><?= (int) $cat['post_count'] ?></span></td>
                    <td class="text-end">
                        <a href="<?= url('/admin/categories/' . $cat['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?= url('/admin/categories/' . $cat['id'] . '/delete') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Delete this category? Posts will be kept but uncategorized.');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No categories yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
