<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container page-shell">
    <header class="page-hero">
        <div class="page-hero-copy">
            <span class="dash-eyebrow">Inventory / Categories</span>
            <h1>Categories</h1>
            <p>Organise products into clear groups so the salon catalogue stays easy to browse.</p>
        </div>
        <div class="page-hero-actions">
            <a class="page-hero-link" href="#editor">Open editor</a>
            <a class="page-hero-link secondary" href="dashboard.php">Back to home</a>
        </div>
    </header>

    <?php if ($message !== ''): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="section editor-section" id="editor">
        <h2><?= $editCategory ? 'Edit Category' : 'Add New Category' ?></h2>

        <form method="POST" action="categories.php" data-validate="category">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editCategory ? 'update' : 'add' ?>">
            <?php if ($editCategory): ?>
                <input type="hidden" name="category_id" value="<?= (int)$editCategory['category_id'] ?>">
            <?php endif; ?>

            <label for="name">Category Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?= e($editCategory['name'] ?? ($_POST['name'] ?? '')) ?>"
                placeholder="Example: Hair Care"
            >

            <label for="description">Description</label>
            <input
                type="text"
                id="description"
                name="description"
                maxlength="255"
                value="<?= e($editCategory['description'] ?? ($_POST['description'] ?? '')) ?>"
                placeholder="Optional description"
            >

            <button type="submit" class="save-button">
                <?= $editCategory ? 'Update Category' : 'Add Category' ?>
            </button>

            <?php if ($editCategory): ?>
                <a href="categories.php" class="cancel-link">Cancel Editing</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="section listing-section">
        <div class="listing-head">
            <h2>All Categories</h2>
            <span class="listing-count"><?= count($categories) ?> records</span>
        </div>

        <?php if (count($categories) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= (int)$category['category_id'] ?></td>
                                <td><?= e($category['name']) ?></td>
                                <td><?= e($category['description'] ?? '') ?></td>
                                <td><?= (int)$category['product_count'] ?></td>
                                <td><?= e($category['created_at']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="categories.php?edit=<?= (int)$category['category_id'] ?>">Edit</a>
                                        <form method="POST" action="categories.php" data-confirm="Delete this category?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="category_id" value="<?= (int)$category['category_id'] ?>">
                                            <button type="submit" class="delete-button">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-message">No categories have been added yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
