<?php
// users.php - System Admin creates accounts, assigns roles and deletes accounts
require_once 'core/models.php';
requireRole('admin');
renderHeader('User & Role Management');

$roles = ['resident', 'staff', 'admin'];
?>

<div class="card">
    <h3>Create account</h3>
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="create_user">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role"><?php options($roles, 'staff'); ?></select>
        <button type="submit">Create</button>
    </form>
    <small>Note: accounts created here with the "resident" role have no resident profile. Residents should register themselves.</small>
</div>

<table>
    <tr><th>Username</th><th>Email</th><th>Role</th><th></th></tr>
    <?php foreach (getAllUsers() as $u) { ?>
        <tr>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['email_address']) ?></td>
            <td>
                <form class="inline" method="post" action="core/handleForms.php">
                    <input type="hidden" name="action" value="change_role">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <select name="role"><?php options($roles, $u['role']); ?></select>
                    <button type="submit">Save</button>
                </form>
            </td>
            <td>
                <?php if ($u['id'] != currentUserId()) { ?>
                    <form class="inline" method="post" action="core/handleForms.php" onsubmit="return confirm('Delete this account?')">
                        <input type="hidden" name="action" value="delete_user">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button class="btn-red" type="submit">Delete</button>
                    </form>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
