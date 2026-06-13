<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('/') ?>">
            <i class="bi bi-journal-richtext"></i> <?= e(APP_NAME) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= url('/') ?>">Home</a></li>
                <?php if (auth_check()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/posts/create') ?>">Write</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/my-posts') ?>">My Posts</a></li>
                <?php endif; ?>
                <?php if (auth_is_admin()): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?= url('/admin') ?>">Admin</a></li>
                <?php endif; ?>
            </ul>

            <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="<?= url('/') ?>" method="get">
                <input class="form-control form-control-sm me-2" type="search" name="q"
                       placeholder="Search posts..." aria-label="Search"
                       value="<?= e($_GET['q'] ?? '') ?>">
                <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <ul class="navbar-nav mb-2 mb-lg-0">
                <?php if (auth_check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= e(auth_user()['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= url('/profile') ?>">Profile</a></li>
                            <li><a class="dropdown-item" href="<?= url('/my-posts') ?>">My Posts</a></li>
                            <?php if (auth_is_admin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= url('/admin') ?>">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= url('/logout') ?>" method="post" class="px-1">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">Log out</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2 mt-1 mt-lg-0" href="<?= url('/register') ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
