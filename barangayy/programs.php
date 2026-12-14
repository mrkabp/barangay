<?php
// programs.php - list of scholarships, financial assistance and benefits.
// Visitors and residents can view. Residents also get an Apply button.
require_once 'core/models.php';
renderHeader('Scholarships, Financial Assistance & Benefits');

$type = $_GET['type'] ?? '';
$programs = getPrograms($type);
$resident = hasRole('resident') ? getResidentByUser(currentUserId()) : null;
?>

<form method="get" class="no-print">
    <select name="type" onchange="this.form.submit()">
        <option value="">All types</option>
        <?php options(PROGRAM_TYPES, $type); ?>
    </select>
</form>

<?php foreach ($programs as $p) { $open = isProgramOpen($p); ?>
    <div class="card">
        <span class="tag"><?= e($p['type']) ?></span>
        <span class="tag <?= $open ? 'open' : 'closed' ?>"><?= $open ? 'Open' : 'Closed / Expired' ?></span>
        <h3><?= e($p['title']) ?></h3>
        <p><?= nl2br(e($p['description'])) ?></p>
        <p><b>Qualifications:</b> <?= nl2br(e($p['qualifications'])) ?></p>
        <p><b>Requirements:</b> <?= nl2br(e($p['requirements'])) ?></p>
        <p><b>Deadline:</b> <?= e($p['deadline']) ?></p>

        <?php if ($resident && $open) { ?>
            <?php if (hasApplied($p['id'], $resident['id'])) { ?>
                <b>You already applied.</b>
            <?php } else { ?>
                <?php if (!isEligible($p, $resident)) echo '<p><i>Note: your profile may not match the age/education/income rules.</i></p>'; ?>
                <form method="post" action="core/handleForms.php">
                    <input type="hidden" name="action" value="apply">
                    <input type="hidden" name="program_id" value="<?= $p['id'] ?>">
                    <button type="submit">Apply</button>
                </form>
            <?php } ?>
        <?php } ?>
    </div>
<?php } ?>

<?php renderFooter(); ?>
