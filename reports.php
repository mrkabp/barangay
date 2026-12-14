<?php
// reports.php - monthly report for Barangay Staff (counts of residents, applications, concerns)
require_once 'core/models.php';
requireRole('staff');
renderHeader('Monthly Report');

$month = $_GET['month'] ?? date('Y-m');                       // example: 2026-12
$start = $month . '-01';
$end   = date('Y-m-d', strtotime("$start +1 month"));

$applications = countByStatus('applications', 'submitted_at', $start, $end);
$concerns     = countByStatus('concerns', 'created_at', $start, $end);
?>

<form method="get" class="no-print">
    <input type="month" name="month" value="<?= e($month) ?>" style="width:auto">
    <button type="submit">Show</button>
    <button type="button" onclick="window.print()">Print</button>
</form>

<div class="card">
    <h3>Residents</h3>
    <p>Total registered residents: <b><?= countRows('residents') ?></b><br>
       New this month: <b><?= newResidentsBetween($start, $end) ?></b></p>
</div>

<div class="card">
    <h3>Applications submitted in <?= e($month) ?></h3>
    <p>Pending: <b><?= $applications['pending'] ?? 0 ?></b> |
       Approved: <b><?= $applications['approved'] ?? 0 ?></b> |
       Rejected: <b><?= $applications['rejected'] ?? 0 ?></b></p>
</div>

<div class="card">
    <h3>Community concerns received in <?= e($month) ?></h3>
    <p>Pending: <b><?= $concerns['pending'] ?? 0 ?></b> |
       In review: <b><?= $concerns['in review'] ?? 0 ?></b> |
       Resolved: <b><?= $concerns['resolved'] ?? 0 ?></b></p>
</div>

<?php renderFooter(); ?>
