<?php
// Shared post form (used by create and edit).
$post = $post ?? null;
$currentCategory = $post['category_id'] ?? '';
$currentStatus = $post['status'] ?? 'draft';
?>
<form action="<?= e($action) ?>" method="post">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="title" name="title" maxlength="255" required
               value="<?= old('title', $post['title'] ?? '') ?>">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">— None —</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"
                        <?= (string) old('category_id', (string) $currentCategory) === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <?php $st = old('status', $currentStatus); ?>
                <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft (private)</option>
                <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published (public)</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label for="excerpt" class="form-label">Excerpt <span class="text-muted small">(optional summary)</span></label>
        <textarea class="form-control" id="excerpt" name="excerpt" rows="2" maxlength="500"><?= old('excerpt', $post['excerpt'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
        <textarea class="form-control" id="content" name="content" rows="12" required><?= old('content', $post['content'] ?? '') ?></textarea>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
        <a href="<?= url('/my-posts') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
