<?php
// Needs $page and $totalPages. Keeps the current path and query string.
if ($totalPages <= 1) {
    return;
}

$path = strtok($_SERVER['REQUEST_URI'], '?');
$query = $_GET;

// Build the URL for a given page number.
$query['page'] = $page - 1;
$prevUrl = $path . '?' . http_build_query($query);
$query['page'] = $page + 1;
$nextUrl = $path . '?' . http_build_query($query);
?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $page <= 1 ? '#' : e($prevUrl) ?>">Previous</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $query['page'] = $i; ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= e($path . '?' . http_build_query($query)) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $page >= $totalPages ? '#' : e($nextUrl) ?>">Next</a>
        </li>
    </ul>
</nav>
