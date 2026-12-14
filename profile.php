<?php
// profile.php - a resident updates their personal information
require_once 'core/models.php';
requireRole('resident');
renderHeader('My Profile');

$r = getResidentByUser(currentUserId());
?>

<div class="card">
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="update_profile">

        <label>First name</label>
        <input type="text" name="first_name" value="<?= e($r['first_name']) ?>" required>
        <label>Last name</label>
        <input type="text" name="last_name" value="<?= e($r['last_name']) ?>" required>
        <label>Birthdate</label>
        <input type="date" name="birthdate" value="<?= e($r['birthdate']) ?>" required>
        <label>Sex</label>
        <select name="sex"><?php options(['Male', 'Female'], $r['sex']); ?></select>
        <label>Contact number</label>
        <input type="text" name="contact_number" value="<?= e($r['contact_number']) ?>">
        <label>Education level</label>
        <select name="education_level"><?php options(EDUCATION_LEVELS, $r['education_level']); ?></select>
        <label>Socioeconomic status</label>
        <select name="socioeconomic_status"><?php options(INCOME_LEVELS, $r['socioeconomic_status']); ?></select>

        <button type="submit">Save changes</button>
    </form>
</div>

<?php renderFooter(); ?>
