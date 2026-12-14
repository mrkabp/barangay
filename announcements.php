<?php
// announcements.php - everyone can read published announcements
require_once 'core/models.php';
renderHeader('Barangay Announcements');
?>

<?php foreach (getAnnouncements(true) as $a) { ?>
    <div class="card">
        <h3><?= e($a['title']) ?></h3>
        <p><?= nl2br(e($a['details'])) ?></p>
        <small>Posted: <?= e($a['created_at']) ?></small>
    </div>
<?php } ?>

<?php renderFooter(); ?>
