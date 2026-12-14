<?php
// core/layout.php
// The menu (top) and footer (bottom) that every page shares.
// The menu changes depending on who is logged in.

function renderHeader($title) {
    $menus = [
        'visitor' => [
            'index.php' => 'Home', 'programs.php' => 'Programs',
            'announcements.php' => 'Announcements', 'login.php' => 'Login', 'register.php' => 'Register'],
        'resident' => [
            'dashboard.php' => 'Dashboard', 'programs.php' => 'Programs', 'my_applications.php' => 'My Applications',
            'concerns.php' => 'My Concerns', 'announcements.php' => 'Announcements',
            'profile.php' => 'My Profile', 'logout.php' => 'Logout'],
        'staff' => [
            'dashboard.php' => 'Dashboard', 'residents.php' => 'Residents', 'manage_programs.php' => 'Programs',
            'review_applications.php' => 'Applications', 'manage_announcements.php' => 'Announcements',
            'manage_concerns.php' => 'Concerns', 'reports.php' => 'Reports', 'logout.php' => 'Logout'],
        'admin' => [
            'dashboard.php' => 'Dashboard', 'users.php' => 'Users & Roles',
            'logs.php' => 'Activity Logs', 'logout.php' => 'Logout'],
    ];
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Barangay Utility App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <?php foreach ($menus[currentRole()] as $link => $label) { ?>
        <a href="<?= $link ?>"><?= $label ?></a>
    <?php } ?>
</nav>
<div class="container">
    <h1><?= e($title) ?></h1>
    <?php showMessage(); ?>
<?php
}

function renderFooter() {
    ?>
</div>
</body>
</html>
<?php
}
