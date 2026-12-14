<?php
// index.php - public home page (Visitor can see this without logging in)
require_once 'core/models.php';
renderHeader('Web-based Barangay Utility Application');

$announcements = getAnnouncements(true, 3);
$programs = array_filter(getPrograms(), 'isProgramOpen');
?>

<div class="card">
    <p>Find scholarships, financial assistance and government benefits in our barangay,
       send your concerns, and check your application status online.</p>
    <?php if (!isLoggedIn()) { ?>
        <a class="btn" href="register.php">Create an account</a>
        <a class="btn" href="login.php">Login</a>
    <?php } else { ?>
        <a class="btn" href="dashboard.php">Go to my dashboard</a>
    <?php } ?>
</div>

<h2>Latest Announcements</h2>
<?php foreach ($announcements as $a) { ?>
    <div class="card">
        <h3><?= e($a['title']) ?></h3>
        <p><?= nl2br(e($a['details'])) ?></p>
        <small><?= e($a['created_at']) ?></small>
    </div>
<?php } ?>

<h2>Open Programs</h2>
<?php foreach ($programs as $p) { ?>
    <div class="card">
        <span class="tag"><?= e($p['type']) ?></span>
        <h3><?= e($p['title']) ?></h3>
        <p><?= e($p['description']) ?></p>
        <small>Deadline: <?= e($p['deadline']) ?></small>
    </div>
<?php } ?>
<a href="programs.php">See all programs</a>

<?php renderFooter(); ?>
