<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container dash-page" data-dashboard>
    <?php if (($message ?? '') !== ''): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>

    <section class="dash-hero">
        <div class="dash-hero-copy">
            <span class="dash-eyebrow"><?= e(date('l, F j, Y')) ?></span>
            <h1><?= e($greeting) ?>, <span><?= e($username) ?></span></h1>
            <p>Your salon inventory is ready. Review what needs attention, then keep stock moving with confidence.</p>
            <div class="dash-hero-actions">
                <a class="dash-primary" href="stock_movements.php">Record movement</a>
                <a class="dash-secondary" href="products.php">Browse products</a>
                <button type="button" class="dash-refresh" id="dashboardRefresh">Refresh view</button>
            </div>
        </div>
        <div class="dash-hero-side">
            <span class="dash-role role-pill <?= e($role) ?>"><?= e(ucfirst($role)) ?> Access</span>
            <div class="dash-clock-card">
                <span>Current time</span>
                <strong id="liveClock" aria-live="polite">--:--:--</strong>
                <small>Synced with your device</small>
            </div>
            <div class="dash-hero-stat">
                <span>Inventory value</span>
                <strong><?= e(number_format((float)$summary['inventory_value'], 2)) ?></strong>
            </div>
        </div>
    </section>

    <section class="dash-kpis" aria-label="Inventory summary">
        <article class="dash-kpi">
            <div class="kpi-top">
                <span class="kpi-icon">P</span>
                <span class="kpi-trend">Live</span>
            </div>
            <span class="kpi-label">Active products</span>
            <strong class="kpi-value" data-count="<?= (int)$summary['active_products'] ?>"><?= (int)$summary['active_products'] ?></strong>
            <span class="kpi-note">of <?= (int)$summary['products'] ?> total products</span>
        </article>
        <article class="dash-kpi alert">
            <div class="kpi-top">
                <span class="kpi-icon">!</span>
                <span class="kpi-trend">Attention</span>
            </div>
            <span class="kpi-label">Low stock alerts</span>
            <strong class="kpi-value" data-count="<?= (int)$summary['low_stock'] ?>"><?= (int)$summary['low_stock'] ?></strong>
            <span class="kpi-note"><?= (int)$summary['out_of_stock'] ?> currently out of stock</span>
        </article>
        <article class="dash-kpi value">
            <div class="kpi-top">
                <span class="kpi-icon">V</span>
                <span class="kpi-trend">Valuation</span>
            </div>
            <span class="kpi-label">Inventory value</span>
            <strong class="kpi-value" data-count="<?= e(number_format((float)$summary['inventory_value'], 2, '.', '')) ?>" data-decimals="2"><?= e(number_format((float)$summary['inventory_value'], 2)) ?></strong>
            <span class="kpi-note">across active products</span>
        </article>
        <article class="dash-kpi movement">
            <div class="kpi-top">
                <span class="kpi-icon">M</span>
                <span class="kpi-trend">Today</span>
            </div>
            <span class="kpi-label">Stock movements</span>
            <strong class="kpi-value" data-count="<?= (int)$summary['today_movements'] ?>"><?= (int)$summary['today_movements'] ?></strong>
            <span class="kpi-note"><?= (int)$summary['movements'] ?> recorded in total</span>
        </article>
    </section>

    <section class="section dash-workspace">
        <div class="dash-section-head">
            <div>
                <span class="dash-eyebrow dark">Workspace</span>
                <h2>Inventory focus</h2>
                <p>Switch between alerts, activity and stock distribution.</p>
            </div>
            <div class="dash-tabs" role="tablist" aria-label="Inventory focus sections">
                <button
                    type="button"
                    id="dash-tab-alerts"
                    role="tab"
                    aria-selected="true"
                    aria-controls="dash-panel-alerts"
                    class="active"
                    data-dashboard-tab="alerts"
                >
                    Alerts <span class="tab-count"><?= (int)$summary['low_stock'] ?></span>
                </button>
                <button
                    type="button"
                    id="dash-tab-activity"
                    role="tab"
                    aria-selected="false"
                    aria-controls="dash-panel-activity"
                    data-dashboard-tab="activity"
                >
                    Activity
                </button>
                <button
                    type="button"
                    id="dash-tab-categories"
                    role="tab"
                    aria-selected="false"
                    aria-controls="dash-panel-categories"
                    data-dashboard-tab="categories"
                >
                    Categories
                </button>
            </div>
        </div>

        <div
            class="dash-panel"
            id="dash-panel-alerts"
            role="tabpanel"
            aria-labelledby="dash-tab-alerts"
            data-dashboard-panel="alerts"
        >
            <div class="dash-filter-row">
                <label for="lowStockFilter">Filter low-stock items</label>
                <input
                    type="search"
                    id="lowStockFilter"
                    placeholder="Type a product name"
                    autocomplete="off"
                >
                <span class="dash-count" id="lowStockCount"><?= count($lowStockProducts) ?> shown</span>
            </div>

            <?php if (count($lowStockProducts) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Available Stock</th>
                                <th>Reorder Level</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockProducts as $product): ?>
                                <?php
                                $stock = (int)$product['stock'];
                                $reorder = (int)$product['reorder_level'];
                                $critical = $stock === 0 || $stock * 2 <= $reorder;
                                ?>
                                <tr data-low-stock-row data-name="<?= e(strtolower($product['name'])) ?>">
                                    <td><?= e($product['name']) ?></td>
                                    <td><?= $stock ?></td>
                                    <td><?= $reorder ?></td>
                                    <td>
                                        <span class="dash-badge <?= $critical ? 'critical' : 'warning' ?>">
                                            <?= $critical ? 'Urgent' : 'Reorder soon' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-message">No low-stock products. All active products have sufficient stock.</p>
            <?php endif; ?>
        </div>

        <div
            class="dash-panel"
            id="dash-panel-activity"
            role="tabpanel"
            aria-labelledby="dash-tab-activity"
            data-dashboard-panel="activity"
            hidden
        >
            <?php if (count($recentMovements) > 0): ?>
                <ol class="dash-timeline">
                    <?php foreach ($recentMovements as $movement): ?>
                        <?php $timestamp = strtotime($movement['movement_date']) ?: time(); ?>
                        <li class="dash-timeline-item">
                            <span class="dash-timeline-dot <?= e($movement['type']) ?>"></span>
                            <div class="dash-timeline-copy">
                                <strong><?= e($movement['product_name']) ?></strong>
                                <span>
                                    <?= $movement['type'] === 'in' ? 'Stock received' : 'Stock issued' ?>
                                    -
                                    <?= (int)$movement['quantity'] ?> units
                                </span>
                            </div>
                            <time datetime="<?= e(date('c', $timestamp)) ?>"><?= e(date('M j, g:i A', $timestamp)) ?></time>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <p class="empty-message">No stock movements recorded yet.</p>
            <?php endif; ?>
        </div>

        <div
            class="dash-panel"
            id="dash-panel-categories"
            role="tabpanel"
            aria-labelledby="dash-tab-categories"
            data-dashboard-panel="categories"
            hidden
        >
            <?php
            $counts = array_column($categoryBreakdown, 'product_count');
            $maxCategoryCount = count($counts) > 0 ? max(1, ...$counts) : 1;
            ?>
            <?php if (count($categoryBreakdown) > 0): ?>
                <div class="dash-bars">
                    <?php foreach ($categoryBreakdown as $category): ?>
                        <?php $percent = (int)round(((int)$category['product_count'] / $maxCategoryCount) * 100); ?>
                        <div class="dash-bar-row">
                            <div class="dash-bar-label">
                                <span><?= e($category['category_name']) ?></span>
                                <strong><?= (int)$category['product_count'] ?> products</strong>
                            </div>
                            <div class="dash-bar-track">
                                <span class="dash-bar-fill" style="width: <?= $percent ?>%"></span>
                            </div>
                            <small><?= (int)$category['stock_total'] ?> units in stock</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">No categories available yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section dash-actions-section">
        <div class="dash-section-head">
            <div>
                <span class="dash-eyebrow dark">Shortcuts</span>
                <h2>Quick actions</h2>
                <p>Jump straight into the task you need.</p>
            </div>
        </div>
        <div class="dash-quick-grid">
            <a class="dash-quick-action" href="products.php">
                <span class="quick-icon">P</span>
                <strong>Products</strong>
                <span>Add, edit and review items</span>
            </a>
            <a class="dash-quick-action" href="stock_movements.php">
                <span class="quick-icon">M</span>
                <strong>Movements</strong>
                <span>Record stock in or out</span>
            </a>
            <a class="dash-quick-action" href="categories.php">
                <span class="quick-icon">C</span>
                <strong>Categories</strong>
                <span>Keep product groups tidy</span>
            </a>
            <a class="dash-quick-action" href="suppliers.php">
                <span class="quick-icon">S</span>
                <strong>Suppliers</strong>
                <span>Manage restock contacts</span>
            </a>
            <?php if ($role === 'admin'): ?>
                <a class="dash-quick-action" href="users.php">
                    <span class="quick-icon">U</span>
                    <strong>Users</strong>
                    <span>Manage salon accounts</span>
                </a>
            <?php endif; ?>
        </div>
    </section>

    <section class="dash-tips">
        <span class="dash-tip-icon">I</span>
        <div class="dash-tip-copy">
            <span class="dash-eyebrow dark">Daily tip</span>
            <p id="tipText" aria-live="polite">Enter a stock movement after every delivery or sale to keep totals accurate.</p>
        </div>
        <button type="button" id="nextTip">Next tip</button>
    </section>

    <div class="dash-toast" id="dashboardToast" role="status" aria-live="polite"></div>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
