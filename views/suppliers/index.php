<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container page-shell">
    <header class="page-hero">
        <div class="page-hero-copy">
            <span class="dash-eyebrow">Inventory / Suppliers</span>
            <h1>Suppliers</h1>
            <p>Keep trusted salon suppliers and their contact details ready for every restock.</p>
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
        <h2><?= $editSupplier ? 'Edit Supplier' : 'Add New Supplier' ?></h2>

        <form method="POST" action="suppliers.php" data-validate="supplier">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editSupplier ? 'update' : 'add' ?>">
            <?php if ($editSupplier): ?>
                <input type="hidden" name="supplier_id" value="<?= (int)$editSupplier['supplier_id'] ?>">
            <?php endif; ?>

            <label for="name">Supplier Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="150"
                required
                value="<?= e($editSupplier['name'] ?? ($_POST['name'] ?? '')) ?>"
                placeholder="Example: Beauty World Supplies"
            >

            <label for="phone">Phone Number</label>
            <input
                type="text"
                id="phone"
                name="phone"
                maxlength="30"
                value="<?= e($editSupplier['phone'] ?? ($_POST['phone'] ?? '')) ?>"
                placeholder="Example: +250788000111"
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="150"
                value="<?= e($editSupplier['email'] ?? ($_POST['email'] ?? '')) ?>"
                placeholder="Example: orders@example.com"
            >

            <button type="submit" class="save-button">
                <?= $editSupplier ? 'Update Supplier' : 'Add Supplier' ?>
            </button>

            <?php if ($editSupplier): ?>
                <a href="suppliers.php" class="cancel-link">Cancel Editing</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="section listing-section">
        <div class="listing-head">
            <h2>All Suppliers</h2>
            <span class="listing-count"><?= count($suppliers) ?> records</span>
        </div>

        <?php if (count($suppliers) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($suppliers as $supplier): ?>
                            <tr>
                                <td><?= (int)$supplier['supplier_id'] ?></td>
                                <td><?= e($supplier['name']) ?></td>
                                <td><?= e($supplier['phone'] ?? '') ?></td>
                                <td><?= e($supplier['email'] ?? '') ?></td>
                                <td><?= e($supplier['created_at']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="suppliers.php?edit=<?= (int)$supplier['supplier_id'] ?>">Edit</a>
                                        <form method="POST" action="suppliers.php" data-confirm="Delete this supplier?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="supplier_id" value="<?= (int)$supplier['supplier_id'] ?>">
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
            <p class="empty-message">No suppliers have been registered yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
