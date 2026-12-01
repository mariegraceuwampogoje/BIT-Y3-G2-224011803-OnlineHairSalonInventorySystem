<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="auth-container">
    <div class="auth-shell">
        <aside class="auth-brand-panel">
            <a class="brand brand-light" href="login.php">
                <span class="brand-mark">HS</span>
                <span>
                    <strong>Hair Salon</strong>
                    <small>Inventory System</small>
                </span>
            </a>
            <h1>Inventory, beautifully organised.</h1>
            <p>Track products, suppliers, categories and every stock movement from one clean dashboard.</p>
            <ul class="auth-highlights">
                <li>Live low-stock alerts</li>
                <li>Fast JSON-powered product search</li>
                <li>Secure role-based access</li>
            </ul>
        </aside>

        <section class="auth-card">
            <div class="auth-icon">HS</div>
            <span class="auth-chip">Secure Staff Portal</span>
            <h1>Welcome Back</h1>
            <p class="muted">Sign in to manage your salon inventory.</p>

            <?php if ($message !== ''): ?>
                <div class="<?= e($messageType) ?>"><?= e($message) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="loginForm" data-validate="auth">
                <?= csrfField() ?>
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    value="<?= e($_POST['email'] ?? '') ?>"
                    placeholder="you@example.com"
                    autocomplete="username"
                    required
                >
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
                <button type="submit">Sign In</button>
            </form>

            <p class="auth-link">Don't have an account? <a href="register.php">Create one</a></p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
