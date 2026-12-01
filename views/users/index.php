<?php include __DIR__ . '/../../includes/header.php'; ?>
<main class="container page-shell">
    <header class="page-hero">
        <div class="page-hero-copy">
            <span class="dash-eyebrow">Administration / Users</span>
            <h1>Users</h1>
            <p>Manage admin and staff accounts with role-based access to the salon system.</p>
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
        <h2><?= $editUser ? 'Edit User' : 'Add New User' ?></h2>

        <form method="POST" action="users.php" data-validate="user">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'add' ?>">
            <?php if ($editUser): ?>
                <input type="hidden" name="user_id" value="<?= (int)$editUser['user_id'] ?>">
            <?php endif; ?>

            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                maxlength="100"
                required
                value="<?= e($editUser['username'] ?? ($_POST['username'] ?? '')) ?>"
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="150"
                required
                value="<?= e($editUser['email'] ?? ($_POST['email'] ?? '')) ?>"
            >

            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="staff" <?= (!$editUser || $editUser['role'] === 'staff') ? 'selected' : '' ?>>Staff</option>
                <option value="admin" <?= ($editUser && $editUser['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
            </select>

            <label for="password">
                Password <?= $editUser ? '(leave blank to keep current password)' : '' ?>
            </label>
            <input
                type="password"
                id="password"
                name="password"
                <?= $editUser ? '' : 'required' ?>
                minlength="8"
            >

            <?php if (!$editUser): ?>
                <p class="hint">New users can log in immediately after creation.</p>
            <?php endif; ?>

            <button type="submit" class="save-button">
                <?= $editUser ? 'Update User' : 'Add User' ?>
            </button>

            <?php if ($editUser): ?>
                <a href="users.php" class="cancel-link">Cancel Editing</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="section listing-section">
        <div class="listing-head">
            <h2>All Users</h2>
            <span class="listing-count"><?= count($users) ?> records</span>
        </div>

        <?php if (count($users) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= (int)$user['user_id'] ?></td>
                                <td><?= e($user['username']) ?></td>
                                <td><?= e($user['email']) ?></td>
                                <td>
                                    <span class="role-pill <?= e($user['role']) ?>">
                                        <?= e(ucfirst($user['role'])) ?>
                                    </span>
                                </td>
                                <td><?= e($user['created_at']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="users.php?edit=<?= (int)$user['user_id'] ?>">Edit</a>
                                        <?php if ((int)$user['user_id'] !== $currentUserId): ?>
                                            <form method="POST" action="users.php" data-confirm="Delete this user?">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="user_id" value="<?= (int)$user['user_id'] ?>">
                                                <button type="submit" class="delete-button">Delete</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="muted">You</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-message">No users have been registered yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
