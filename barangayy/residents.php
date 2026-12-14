<?php
// residents.php - Barangay Staff add, view and edit resident records
require_once 'core/models.php';
requireRole('staff');
renderHeader('Resident Records');

// If the URL has ?edit=5 we fill the form with that resident, otherwise it is an empty "add" form.
$r = isset($_GET['edit']) ? getResident($_GET['edit']) : null;
?>

<div class="card">
    <h3><?= $r ? 'Edit resident' : 'Add resident' ?></h3>
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="save_resident">
        <input type="hidden" name="id" value="<?= e($r['id'] ?? '') ?>">

        <label>First name</label>
        <input type="text" name="first_name" value="<?= e($r['first_name'] ?? '') ?>" required>
        <label>Last name</label>
        <input type="text" name="last_name" value="<?= e($r['last_name'] ?? '') ?>" required>
        <label>Birthdate</label>
        <input type="date" name="birthdate" value="<?= e($r['birthdate'] ?? '') ?>" required>
        <label>Sex</label>
        <select name="sex"><?php options(['Male', 'Female'], $r['sex'] ?? ''); ?></select>
        <label>Contact number</label>
        <input type="text" name="contact_number" value="<?= e($r['contact_number'] ?? '') ?>">
        <label>Education level</label>
        <select name="education_level"><?php options(EDUCATION_LEVELS, $r['education_level'] ?? ''); ?></select>
        <label>Socioeconomic status</label>
        <select name="socioeconomic_status"><?php options(INCOME_LEVELS, $r['socioeconomic_status'] ?? ''); ?></select>
        <label>Household</label>
        <select name="household_id">
            <option value="">-- none --</option>
            <?php foreach (getHouseholds() as $h) { ?>
                <option value="<?= $h['id'] ?>" <?= ($r['household_id'] ?? '') == $h['id'] ? 'selected' : '' ?>><?= e($h['household_name']) ?></option>
            <?php } ?>
        </select>

        <button type="submit">Save resident</button>
        <?php if ($r) echo '<a class="btn" href="residents.php">Cancel</a>'; ?>
    </form>
</div>

<div class="card">
    <h3>Add household</h3>
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="add_household">
        <input type="text" name="household_name" placeholder="Household name" required>
        <input type="text" name="address" placeholder="Address">
        <button type="submit">Add household</button>
    </form>
</div>

<table>
    <tr><th>Name</th><th>Age</th><th>Education</th><th>Income</th><th>Household</th><th></th></tr>
    <?php foreach (getAllResidents() as $row) { ?>
        <tr>
            <td><?= e($row['last_name'] . ', ' . $row['first_name']) ?></td>
            <td><?= age($row['birthdate']) ?></td>
            <td><?= e($row['education_level']) ?></td>
            <td><?= e($row['socioeconomic_status']) ?></td>
            <td><?= e($row['household_name']) ?></td>
            <td><a href="residents.php?edit=<?= $row['id'] ?>">Edit</a></td>
        </tr>
    <?php } ?>
</table>

<?php renderFooter(); ?>
