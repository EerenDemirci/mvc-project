<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-4"><i class="bi bi-pencil-square"></i> Edit Post</h1>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <?php
                $action = url('/posts/' . $post['id'] . '/update');
                $submitLabel = 'Save Changes';
                require BASE_PATH . '/app/Views/posts/_form.php';
                ?>
            </div>
        </div>
    </div>
</div>
