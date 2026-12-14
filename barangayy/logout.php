<?php
// logout.php - ends the session and goes back to the home page
require_once 'core/models.php';

if (isLoggedIn()) logActivity(currentUserId(), 'logout');
session_destroy();

header("Location: index.php");
exit;
