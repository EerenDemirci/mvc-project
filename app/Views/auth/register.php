<h2 class="h4 mb-4 text-center">Create an account</h2>

<form action="<?= url('/register') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" autofocus required
               minlength="3" maxlength="50" value="<?= old('username') ?>">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required
               maxlength="100" value="<?= old('email') ?>">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required minlength="6">
        <div class="form-text">At least 6 characters.</div>
    </div>
    <div class="mb-3">
        <label for="password_confirm" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Register</button>
</form>

<hr class="my-4">
<p class="text-center mb-0 small">
    Already have an account? <a href="<?= url('/login') ?>">Log in</a>.
</p>
