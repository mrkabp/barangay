<?php
// review_applications.php - Barangay Staff approve or reject applications
require_once 'core/models.php';
requireRole('staff');
renderHeader('Review Applications');

$filter = $_GET['status'] ?? 'pending';
$applications = getApplications(null, $filter);
?>

<form method="get" class="no-print">
    <select name="status" onchange="this.form.submit()">
        <option value="">All</option>
        <?php options(['pending', 'approved', 'rejected'], $filter); ?>
    </select>
</form>

<table>
    <tr><th>Resident</th><th>Age</th><th>Education / Income</th><th>Program</th><th>Status</th><th>Decision</th></tr>
    <?php foreach ($applications as $a) { ?>
        <tr>
            <td><?= e($a['resident_name']) ?></td>
            <td><?= age($a['birthdate']) ?></td>
            <td><?= e($a['education_level']) ?> / <?= e($a['socioeconomic_status']) ?></td>
            <td><?= e($a['program_title']) ?></td>
            <td><span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
            <td>
                <?php if ($a['status'] == 'pending') { ?>
                    <form method="post" action="core/handleForms.php">
                        <input type="hidden" name="action" value="review_application">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <input type="text" name="remarks" placeholder="Remarks (optional)">
                        <button class="btn-green" name="decision" value="approved">Approve</button>
                        <button class="btn-red" name="decision" value="rejected">Reject</button>
                    </form>
                <?php } else { echo e($a['remarks']); } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
