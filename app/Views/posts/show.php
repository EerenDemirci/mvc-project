<div class="row justify-content-center">
    <div class="col-lg-8">
        <article class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <?php if ($post['status'] === 'draft'): ?>
                    <span class="badge text-bg-warning mb-2"><i class="bi bi-eye-slash"></i> Draft (preview)</span>
                <?php endif; ?>
                <?php if (!empty($post['category_name'])): ?>
                    <a href="<?= url('/category/' . $post['category_slug']) ?>"
                       class="badge text-bg-primary text-decoration-none mb-2"><?= e($post['category_name']) ?></a>
                <?php endif; ?>

                <h1 class="h2 mb-2"><?= e($post['title']) ?></h1>
                <p class="text-muted small mb-4">
                    <i class="bi bi-person"></i> <?= e($post['author_name']) ?>
                    &middot; <i class="bi bi-calendar3"></i> <?= e(format_date($post['created_at'])) ?>
                </p>

                <div class="post-content fs-5">
                    <?= nl2br(e($post['content'])) ?>
                </div>

                <?php if (auth_is_admin() || (auth_check() && (int) $post['user_id'] === auth_id())): ?>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="<?= url('/posts/' . $post['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="<?= url('/posts/' . $post['id'] . '/delete') ?>" method="post"
                              onsubmit="return confirm('Delete this post?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </article>

        <!-- Comments -->
        <section id="comments" class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 mb-3"><i class="bi bi-chat-dots"></i> Comments (<?= count($comments) ?>)</h2>

                <?php if (empty($comments)): ?>
                    <p class="text-muted">No comments yet. Be the first to comment!</p>
                <?php else: ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="border-bottom pb-2 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong><?= e($comment['author_name']) ?></strong>
                                <span class="text-muted small"><?= e(format_date($comment['created_at'])) ?></span>
                            </div>
                            <p class="mb-1"><?= nl2br(e($comment['content'])) ?></p>
                            <?php if (auth_is_admin() || (auth_check() && (int) $comment['user_id'] === auth_id())): ?>
                                <form action="<?= url('/comments/' . $comment['id'] . '/delete') ?>" method="post"
                                      onsubmit="return confirm('Delete this comment?');">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-link btn-sm text-danger p-0">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (auth_check()): ?>
                    <form action="<?= url('/posts/' . $post['id'] . '/comments') ?>" method="post" class="mt-3">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label for="content" class="form-label">Add a comment</label>
                            <textarea class="form-control" id="content" name="content" rows="3"
                                      maxlength="1000" required></textarea>
                        </div>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-send"></i> Post comment</button>
                    </form>
                <?php else: ?>
                    <p class="mt-3 mb-0">
                        <a href="<?= url('/login') ?>">Log in</a> to join the conversation.
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <div class="mt-4">
            <a href="<?= url('/') ?>" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to all posts</a>
        </div>
    </div>
</div>
