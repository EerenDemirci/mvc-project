<h2 class="h4 mb-4 text-center">Log in to your account</h2>

<form action="<?= url('/login') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="login" class="form-label">Username or Email</label>
        <input type="text" class="form-control" id="login" name="login" autofocus required
               value="<?= old('login') ?>">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Log in</button>
</form>

<hr class="my-4">
<p class="text-center mb-0 small">
    Don't have an account? <a href="<?= url('/register') ?>">Register here</a>.
</p>
