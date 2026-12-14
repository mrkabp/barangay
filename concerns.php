<?php
// concerns.php - a resident sends a concern/suggestion and checks its status
require_once 'core/models.php';
requireRole('resident');
renderHeader('My Community Concerns');

$resident = getResidentByUser(currentUserId());
$concerns = getConcerns($resident['id']);
?>

<div class="card">
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="submit_concern">

        <label>Type</label>
        <select name="type"><?php options(['Concern', 'Suggestion']); ?></select>
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Details</label>
        <textarea name="details" rows="4" required></textarea>

        <button type="submit">Send</button>
    </form>
</div>

<table>
    <tr><th>Date</th><th>Type</th><th>Title</th><th>Status</th></tr>
    <?php foreach ($concerns as $c) { ?>
        <tr>
            <td><?= e($c['created_at']) ?></td>
            <td><?= e($c['type']) ?></td>
            <td><?= e($c['title']) ?></td>
            <td><span class="tag <?= $c['status'] == 'resolved' ? 'resolved' : 'pending' ?>"><?= e($c['status']) ?></span></td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
