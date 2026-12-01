<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container page-shell">
    <header class="page-hero">
        <div class="page-hero-copy">
            <span class="dash-eyebrow">Inventory / Movements</span>
            <h1>Stock Movements</h1>
            <p>Record stock received or issued, then review the full inventory activity ledger.</p>
        </div>
        <div class="page-hero-actions">
            <a class="page-hero-link" href="#editor">Record movement</a>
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
        <h2><?= $editMovement ? 'Edit Stock Movement' : 'Record Stock Movement' ?></h2>

        <?php if (count($products) > 0 || $editMovement): ?>
            <form
                method="POST"
                action="stock_movements.php"
                id="movementForm"
                data-validate="movement"
            >
                <?= csrfField() ?>
                <input type="hidden" name="action" value="<?= $editMovement ? 'update' : 'add' ?>">
                <?php if ($editMovement): ?>
                    <input type="hidden" name="movement_id" value="<?= (int)$editMovement['movement_id'] ?>">
                    <p class="hint">
                        Product: <strong><?= e($editMovement['product_name']) ?></strong>
                        (<?= e($editMovement['brand']) ?>). Editing recalculates current stock.
                    </p>
                <?php else: ?>
                    <label for="product_id">Product</label>
                    <select id="product_id" name="product_id" required>
                        <option value="">-- Choose Product --</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= (int)$product['product_id'] ?>">
                                <?= e($product['name'] . ' (' . $product['brand'] . ') - Available: ' . $product['stock']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <label for="type">Movement Type</label>
                <select id="type" name="type" required>
                    <option value="">-- Choose Type --</option>
                    <option value="in" <?= ($editMovement && $editMovement['type'] === 'in') ? 'selected' : '' ?>>
                        Stock IN (Receive Products)
                    </option>
                    <option value="out" <?= ($editMovement && $editMovement['type'] === 'out') ? 'selected' : '' ?>>
                        Stock OUT (Use or Sell Products)
                    </option>
                </select>

                <label for="quantity">Quantity</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    min="1"
                    required
                    value="<?= e($editMovement['quantity'] ?? ($_POST['quantity'] ?? '')) ?>"
                >

                <label for="supplier_id">Supplier (required for Stock IN)</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="">-- Select Supplier --</option>
                    <?php
                    $selectedSupplier = $editMovement['supplier_id'] ?? null;
                    foreach ($suppliers as $supplier):
                    ?>
                        <option
                            value="<?= (int)$supplier['supplier_id'] ?>"
                            <?= ($selectedSupplier && (int)$selectedSupplier === (int)$supplier['supplier_id']) ? 'selected' : '' ?>
                        >
                            <?= e($supplier['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="movement_date">Movement Date</label>
                <input
                    type="datetime-local"
                    id="movement_date"
                    name="movement_date"
                    required
                    value="<?= e($editMovement ? date('Y-m-d\TH:i', strtotime($editMovement['movement_date'])) : date('Y-m-d\TH:i')) ?>"
                >

                <button type="submit" class="save-button">
                    <?= $editMovement ? 'Update Movement' : 'Record Movement' ?>
                </button>

                <?php if ($editMovement): ?>
                    <a href="stock_movements.php" class="cancel-link">Cancel Editing</a>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <p class="empty-message">Please add at least one product before recording stock movements.</p>
        <?php endif; ?>
    </section>

    <section class="section listing-section">
        <div class="listing-head">
            <h2>Stock Movement History</h2>
            <span class="listing-count"><?= count($movements) ?> records</span>
        </div>

        <?php if (count($movements) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Supplier</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movements as $movement): ?>
                            <tr>
                                <td><?= (int)$movement['movement_id'] ?></td>
                                <td><?= e($movement['movement_date']) ?></td>
                                <td><?= e($movement['product_name']) ?></td>
                                <td><?= e($movement['category_name']) ?></td>
                                <td>
                                    <?php if ($movement['type'] === 'in'): ?>
                                        <span class="stock-in">STOCK IN</span>
                                    <?php else: ?>
                                        <span class="stock-out">STOCK OUT</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int)$movement['quantity'] ?></td>
                                <td><?= e($movement['supplier_name'] ?? 'Not specified') ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="stock_movements.php?edit=<?= (int)$movement['movement_id'] ?>">Edit</a>
                                        <form method="POST" action="stock_movements.php" data-confirm="Delete this movement and recalculate stock?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="movement_id" value="<?= (int)$movement['movement_id'] ?>">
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
            <p class="empty-message">No stock movements have been recorded yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
