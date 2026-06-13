<h1 class="h3 mb-4">Edit Category</h1>

<div class="card shadow-sm">
    <div class="card-body p-4" style="max-width: 480px;">
        <form action="<?= url('/admin/categories/' . $category['id'] . '/update') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Category name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" maxlength="100" required
                       value="<?= old('name', $category['name']) ?>" autofocus>
                <div class="form-text">Current slug: <code><?= e($category['slug']) ?></code></div>
            </div>
            <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
            <a href="<?= url('/admin/categories') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
