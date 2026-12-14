<?php
// manage_announcements.php - Barangay Staff create, edit and delete announcements
require_once 'core/models.php';
requireRole('staff');
renderHeader('Manage Announcements');

$a = isset($_GET['edit']) ? getAnnouncement($_GET['edit']) : null;
?>

<div class="card">
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="save_announcement">
        <input type="hidden" name="id" value="<?= e($a['id'] ?? '') ?>">

        <label>Title</label>
        <input type="text" name="title" value="<?= e($a['title'] ?? '') ?>" required>
        <label>Details</label>
        <textarea name="details" rows="4" required><?= e($a['details'] ?? '') ?></textarea>
        <label>Status</label>
        <select name="status"><?php options(['published', 'draft'], $a['status'] ?? 'published'); ?></select>

        <button type="submit"><?= $a ? 'Save changes' : 'Post announcement' ?></button>
        <?php if ($a) echo '<a class="btn" href="manage_announcements.php">Cancel</a>'; ?>
    </form>
</div>

<table>
    <tr><th>Title</th><th>Status</th><th>Posted</th><th></th></tr>
    <?php foreach (getAnnouncements(false) as $row) { ?>
        <tr>
            <td><?= e($row['title']) ?></td>
            <td><span class="tag <?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
            <td><?= e($row['created_at']) ?></td>
            <td>
                <a href="manage_announcements.php?edit=<?= $row['id'] ?>">Edit</a>
                <form class="inline" method="post" action="core/handleForms.php" onsubmit="return confirm('Delete this announcement?')">
                    <input type="hidden" name="action" value="delete_announcement">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button class="btn-red" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
