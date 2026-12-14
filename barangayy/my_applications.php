<?php
// my_applications.php - a resident checks the status of their applications
require_once 'core/models.php';
requireRole('resident');
renderHeader('My Applications');

$resident = getResidentByUser(currentUserId());
$applications = getApplications($resident['id']);
?>

<table>
    <tr><th>Program</th><th>Type</th><th>Submitted</th><th>Status</th><th>Remarks</th></tr>
    <?php foreach ($applications as $a) { ?>
        <tr>
            <td><?= e($a['program_title']) ?></td>
            <td><?= e($a['program_type']) ?></td>
            <td><?= e($a['submitted_at']) ?></td>
            <td><span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
            <td><?= e($a['remarks']) ?></td>
        </tr>
    <?php } ?>
</table>
<?php if (!$applications) echo '<p>You have no applications yet. <a href="programs.php">Browse programs</a>.</p>'; ?>

<?php renderFooter(); ?>
