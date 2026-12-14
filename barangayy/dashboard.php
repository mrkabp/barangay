<?php
// dashboard.php - the HOMEPAGE of each logged-in role (resident, staff, admin)
require_once 'core/models.php';
requireRole(['resident', 'staff', 'admin']);

renderHeader('Dashboard - ' . ucfirst(currentRole()));
echo '<p>Welcome, <b>' . e($_SESSION['user']['username']) . '</b>!</p>';
?>

<?php if (hasRole('resident')) {
    $resident = getResidentByUser(currentUserId()); ?>
    <div class="grid">
        <div class="card"><div class="big"><?= countRows('applications', 'resident_id = ' . (int)$resident['id'] . " AND status = 'pending'") ?></div>Pending applications</div>
        <div class="card"><div class="big"><?= countRows('applications', 'resident_id = ' . (int)$resident['id'] . " AND status = 'approved'") ?></div>Approved applications</div>
        <div class="card"><div class="big"><?= countRows('concerns', 'resident_id = ' . (int)$resident['id']) ?></div>Concerns sent</div>
    </div>
    <a class="btn" href="programs.php">Browse programs</a>
    <a class="btn" href="concerns.php">Send a concern</a>

<?php } elseif (hasRole('staff')) { ?>
    <div class="grid">
        <div class="card"><div class="big"><?= countRows('applications', "status = 'pending'") ?></div><a href="review_applications.php">Pending applications</a></div>
        <div class="card"><div class="big"><?= countRows('residents') ?></div><a href="residents.php">Residents</a></div>
        <div class="card"><div class="big"><?= countRows('programs', "status = 'open' AND deadline >= CURDATE()") ?></div><a href="manage_programs.php">Open programs</a></div>
        <div class="card"><div class="big"><?= countRows('concerns', "status != 'resolved'") ?></div><a href="manage_concerns.php">Unresolved concerns</a></div>
    </div>

<?php } else { // admin ?>
    <div class="grid">
        <div class="card"><div class="big"><?= countRows('users') ?></div><a href="users.php">User accounts</a></div>
        <div class="card"><div class="big"><?= countRows('users', "role = 'staff'") ?></div>Staff accounts</div>
        <div class="card"><div class="big"><?= countRows('activity_logs') ?></div><a href="logs.php">Activity log entries</a></div>
    </div>
<?php } ?>

<?php renderFooter(); ?>
