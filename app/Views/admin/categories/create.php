<h1 class="h3 mb-4">New Category</h1>

<div class="card shadow-sm">
    <div class="card-body p-4" style="max-width: 480px;">
        <form action="<?= url('/admin/categories') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Category name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" maxlength="100" required
                       value="<?= old('name') ?>" autofocus>
                <div class="form-text">A URL-friendly slug is generated automatically.</div>
            </div>
            <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Create</button>
            <a href="<?= url('/admin/categories') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
