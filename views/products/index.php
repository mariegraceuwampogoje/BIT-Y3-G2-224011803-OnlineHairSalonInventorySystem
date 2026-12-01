<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container page-shell">
    <header class="page-hero">
        <div class="page-hero-copy">
            <span class="dash-eyebrow">Inventory / Products</span>
            <h1>Products</h1>
            <p>Add salon products, monitor stock levels and keep reorder alerts accurate.</p>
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
        <h2><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h2>

        <form method="POST" action="products.php" id="productForm" data-validate="product">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'add' ?>">
            <?php if ($editProduct): ?>
                <input type="hidden" name="product_id" value="<?= (int)$editProduct['product_id'] ?>">
            <?php endif; ?>

            <label for="name">Product Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="150"
                required
                value="<?= e($editProduct['name'] ?? '') ?>"
                placeholder="Example: Moisture Shampoo"
            >

            <label for="brand">Brand</label>
            <input
                type="text"
                id="brand"
                name="brand"
                maxlength="100"
                required
                value="<?= e($editProduct['brand'] ?? '') ?>"
                placeholder="Example: Wella Professionals"
            >

            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Choose Category --</option>
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int)$category['category_id'] ?>"
                        <?= ($editProduct && (int)$editProduct['category_id'] === (int)$category['category_id']) ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (!$editProduct): ?>
                <label for="stock">Initial Stock Quantity</label>
                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    required
                    value="<?= e($_POST['stock'] ?? '0') ?>"
                >
            <?php else: ?>
                <p class="hint">
                    Current stock: <strong><?= (int)$editProduct['stock'] ?></strong>.
                    Change stock through Stock Movements.
                </p>
            <?php endif; ?>

            <label for="reorder_level">Reorder Level</label>
            <input
                type="number"
                id="reorder_level"
                name="reorder_level"
                min="0"
                required
                value="<?= e($editProduct['reorder_level'] ?? ($_POST['reorder_level'] ?? '5')) ?>"
            >

            <label for="price">Price (RWF)</label>
            <input
                type="number"
                id="price"
                name="price"
                min="0"
                step="0.01"
                required
                value="<?= e($editProduct['price'] ?? ($_POST['price'] ?? '')) ?>"
                placeholder="Example: 18000"
            >

            <button type="submit" class="save-button">
                <?= $editProduct ? 'Update Product' : 'Add Product' ?>
            </button>

            <?php if ($editProduct): ?>
                <a href="products.php" class="cancel-link">Cancel Editing</a>
            <?php endif; ?>
        </form>
    </section>

    <?php if (count($products) > 0): ?>
        <section class="section search-section">
            <div class="listing-head">
                <h2>Live Product Search</h2>
                <span class="listing-count">Fetch API</span>
            </div>
            <label for="productSearch">Search by product name, brand or category</label>
            <input
                type="text"
                id="productSearch"
                placeholder="Try typing shampoo or Wella..."
                autocomplete="off"
            >
            <div id="searchResults" aria-live="polite"></div>
        </section>
    <?php endif; ?>

    <section class="section listing-section">
        <div class="listing-head">
            <h2>All Products</h2>
            <span class="listing-count"><?= count($products) ?> records</span>
        </div>

        <?php if (count($products) > 0): ?>
            <div class="table-responsive">
                <table id="productsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Reorder</th>
                            <th>Price</th>
                            <th>Stock Status</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= (int)$product['product_id'] ?></td>
                                <td><?= e($product['name']) ?></td>
                                <td><?= e($product['brand']) ?></td>
                                <td><?= e($product['category_name']) ?></td>
                                <td><?= (int)$product['stock'] ?></td>
                                <td><?= (int)$product['reorder_level'] ?></td>
                                <td><?= e(money($product['price'])) ?></td>
                                <td>
                                    <?php if ((int)$product['stock'] <= (int)$product['reorder_level']): ?>
                                        <span class="low-stock">Low Stock</span>
                                    <?php else: ?>
                                        <span class="normal-stock">Available</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$product['is_active'] === 1): ?>
                                        <span class="normal-stock">Active</span>
                                    <?php else: ?>
                                        <span class="low-stock">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="products.php?edit=<?= (int)$product['product_id'] ?>">Edit</a>
                                        <form method="POST" action="products.php" data-confirm="Change this product status?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="<?= (int)$product['is_active'] === 1 ? 'deactivate' : 'activate' ?>">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>">
                                            <button type="submit" class="edit-button">
                                                <?= (int)$product['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                                            </button>
                                        </form>
                                        <form method="POST" action="products.php" data-confirm="Delete this product?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>">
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
            <p class="empty-message">No products have been added yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
