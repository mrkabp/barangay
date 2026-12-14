<?php
// login.php - login form. The form posts to core/handleForms.php (action = login)
require_once 'core/models.php';
renderHeader('Login');
?>

<div class="card">
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="login">

        <label>Username or email</label>
        <input type="text" name="login" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p>No account yet? <a href="register.php">Register here</a>.</p>
</div>

<?php renderFooter(); ?>
