<?php
// logs.php - System Admin views the latest activity (who did what and when)
require_once 'core/models.php';
requireRole('admin');
renderHeader('Activity Logs');
?>

<table>
    <tr><th>When</th><th>User</th><th>Action</th><th>Details</th></tr>
    <?php foreach (getLogs() as $log) { ?>
        <tr>
            <td><?= e($log['created_at']) ?></td>
            <td><?= e($log['username'] ?? '(deleted user)') ?></td>
            <td><?= e($log['action']) ?></td>
            <td><?= e($log['details']) ?></td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
