<h1 class="h3 mb-4">Manage Users</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int) $user['id'] ?></td>
                    <td class="fw-semibold"><?= e($user['username']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td>
                        <span class="badge text-bg-<?= $user['role'] === 'admin' ? 'warning' : 'secondary' ?>">
                            <?= e(ucfirst($user['role'])) ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= e(format_date($user['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
