<?php
Auth::requireLogin();
$pageTitle = 'Book Catalog';
require VIEWS_PATH . '/shared/layout.php';
?>

<!-- Search & Filters -->
<form method="GET" class="card mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" name="q"
                           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                           placeholder="Title, author, or ISBN…">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Category</label>
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>"
                        <?= ($_GET['category'] ?? '') === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Year</label>
                <input type="number" class="form-control" name="year"
                       value="<?= htmlspecialchars($_GET['year'] ?? '') ?>"
                       placeholder="e.g. 2020" min="1900" max="<?= date('Y') ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check ms-2">
                    <input class="form-check-input" type="checkbox" name="available_only" id="avail"
                           <?= !empty($_GET['available_only']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="avail">Available only</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
                <a href="<?= APP_URL ?>/books" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>
    </div>
</form>

<!-- Book list header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Books <span class="badge bg-secondary"><?= count($books) ?></span></h5>
    </div>
    <?php if (Auth::isLibrarian()): ?>
    <a href="<?= APP_URL ?>/books/add" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Add Book
    </a>
    <?php endif; ?>
</div>

<!-- Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title / Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($books)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-search fa-2x mb-2 d-block"></i>No books found.
                </td></tr>
            <?php else: foreach ($books as $i => $book): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($book['title']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small>
                    </td>
                    <td><code><?= htmlspecialchars($book['isbn']) ?></code></td>
                    <td><?= htmlspecialchars($book['category'] ?? '—') ?></td>
                    <td><?= $book['publication_year'] ?? '—' ?></td>
                    <td>
                        <?php if ($book['available_copies'] > 0): ?>
                            <span class="badge badge-available">
                                <?= $book['available_copies'] ?>/<?= $book['total_copies'] ?> Available
                            </span>
                        <?php else: ?>
                            <span class="badge badge-unavailable">All Issued</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= APP_URL ?>/books/view/<?= $book['id'] ?>"
                           class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                        <?php if (Auth::isLibrarian()): ?>
                        <a href="<?= APP_URL ?>/books/edit/<?= $book['id'] ?>"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="<?= APP_URL ?>/books/delete/<?= $book['id'] ?>"
                              class="d-inline"
                              onsubmit="return confirm('Delete this book?')">
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEWS_PATH . '/shared/layout_end.php'; ?>
