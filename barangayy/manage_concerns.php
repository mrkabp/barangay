<?php
// manage_concerns.php - Barangay Staff review concerns and update their status
require_once 'core/models.php';
requireRole('staff');
renderHeader('Community Concerns');
?>

<table>
    <tr><th>Date</th><th>Resident</th><th>Type</th><th>Concern</th><th>Status</th></tr>
    <?php foreach (getConcerns() as $c) { ?>
        <tr>
            <td><?= e($c['created_at']) ?></td>
            <td><?= e($c['resident_name']) ?></td>
            <td><?= e($c['type']) ?></td>
            <td><b><?= e($c['title']) ?></b><br><?= nl2br(e($c['details'])) ?></td>
            <td>
                <form class="inline" method="post" action="core/handleForms.php">
                    <input type="hidden" name="action" value="update_concern">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <select name="status"><?php options(['pending', 'in review', 'resolved'], $c['status']); ?></select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
