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
            <h1>Join your salon team.</h1>
            <p>Create a staff account to record stock movements and keep product levels accurate.</p>
            <ul class="auth-highlights">
                <li>Simple registration</li>
                <li>Passwords stored as secure hashes</li>
                <li>Instant access to inventory tools</li>
            </ul>
        </aside>

        <section class="auth-card">
            <div class="auth-icon">HS</div>
            <span class="auth-chip">Join The Team</span>
            <h1>Create Account</h1>
            <p class="muted">New accounts are created with the staff role.</p>

            <?php if ($message !== ''): ?>
                <div class="<?= e($messageType) ?>"><?= e($message) ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php" data-validate="register">
                <?= csrfField() ?>
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    maxlength="100"
                    value="<?= e($_POST['username'] ?? '') ?>"
                    placeholder="Choose a username"
                    autocomplete="username"
                    required
                >
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    value="<?= e($_POST['email'] ?? '') ?>"
                    placeholder="you@example.com"
                    autocomplete="email"
                    required
                >
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    placeholder="At least 8 characters"
                    autocomplete="new-password"
                    required
                >
                <label for="confirm_password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    minlength="8"
                    placeholder="Repeat your password"
                    autocomplete="new-password"
                    required
                >
                <button type="submit">Create Account</button>
            </form>

            <p class="auth-link">Already have an account? <a href="login.php">Sign in</a></p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
