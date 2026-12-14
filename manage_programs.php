<?php
// manage_programs.php - Barangay Staff add, edit and delete programs
require_once 'core/models.php';
requireRole('staff');
renderHeader('Manage Programs');

$p = isset($_GET['edit']) ? getProgram($_GET['edit']) : null;   // ?edit=ID fills the form
?>

<div class="card">
    <h3><?= $p ? 'Edit program' : 'Add program' ?></h3>
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="save_program">
        <input type="hidden" name="id" value="<?= e($p['id'] ?? '') ?>">

        <label>Type</label>
        <select name="type"><?php options(PROGRAM_TYPES, $p['type'] ?? ''); ?></select>
        <label>Title</label>
        <input type="text" name="title" value="<?= e($p['title'] ?? '') ?>" required>
        <label>Description</label>
        <textarea name="description" rows="3"><?= e($p['description'] ?? '') ?></textarea>
        <label>Qualifications</label>
        <textarea name="qualifications" rows="3"><?= e($p['qualifications'] ?? '') ?></textarea>
        <label>Requirements</label>
        <textarea name="requirements" rows="3"><?= e($p['requirements'] ?? '') ?></textarea>
        <label>Minimum age (optional)</label>
        <input type="number" name="min_age" value="<?= e($p['min_age'] ?? '') ?>">
        <label>Maximum age (optional)</label>
        <input type="number" name="max_age" value="<?= e($p['max_age'] ?? '') ?>">
        <label>Education level</label>
        <select name="education_level"><?php options(array_merge(['Any'], EDUCATION_LEVELS), $p['education_level'] ?? 'Any'); ?></select>
        <label>Socioeconomic status</label>
        <select name="socioeconomic_status"><?php options(array_merge(['Any'], INCOME_LEVELS), $p['socioeconomic_status'] ?? 'Any'); ?></select>
        <label>Application deadline</label>
        <input type="date" name="deadline" value="<?= e($p['deadline'] ?? '') ?>" required>
        <label>Status</label>
        <select name="status"><?php options(['open', 'closed'], $p['status'] ?? 'open'); ?></select>

        <button type="submit">Save program</button>
        <?php if ($p) echo '<a class="btn" href="manage_programs.php">Cancel</a>'; ?>
    </form>
</div>

<table>
    <tr><th>Title</th><th>Type</th><th>Deadline</th><th>Status</th><th></th></tr>
    <?php foreach (getPrograms() as $row) { ?>
        <tr>
            <td><?= e($row['title']) ?></td>
            <td><?= e($row['type']) ?></td>
            <td><?= e($row['deadline']) ?></td>
            <td><?= isProgramOpen($row) ? 'Open' : 'Closed / Expired' ?></td>
            <td>
                <a href="manage_programs.php?edit=<?= $row['id'] ?>">Edit</a>
                <form class="inline" method="post" action="core/handleForms.php" onsubmit="return confirm('Delete this program?')">
                    <input type="hidden" name="action" value="delete_program">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button class="btn-red" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
