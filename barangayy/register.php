<?php
// register.php - residents create their own account here
require_once 'core/models.php';
renderHeader('Register');
?>

<div class="card">
    <form method="post" action="core/handleForms.php">
        <input type="hidden" name="action" value="register">

        <h3>Account</h3>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" id="password" required>
        <div class="strength"><div id="strength-bar"></div></div>
        <p id="strength-text" class="strength-text">Enter a password</p>
        <small>At least 8 characters, one uppercase letter, and one number or symbol.</small>
        <br><br>

        <h3>Personal Information</h3>
        <label>First name</label>
        <input type="text" name="first_name" required>
        <label>Last name</label>
        <input type="text" name="last_name" required>
        <label>Birthdate</label>
        <input type="date" name="birthdate" max="<?= date('Y-m-d') ?>" required>
        <label>Sex</label>
        <select name="sex"><?php options(['Male', 'Female']); ?></select>
        <label>Contact number</label>
        <input type="text" name="contact_number">
        <label>Education level</label>
        <select name="education_level"><?php options(EDUCATION_LEVELS); ?></select>
        <label>Socioeconomic status</label>
        <select name="socioeconomic_status"><?php options(INCOME_LEVELS); ?></select>

        <button type="submit">Create account</button>
    </form>
</div>

<script>
// CLIENT SIDE: shows how strong the password is while the user types.
// (The server checks the same rules again in core/models.php -> passwordError())
var passwordBox = document.getElementById('password');
var bar  = document.getElementById('strength-bar');
var text = document.getElementById('strength-text');

passwordBox.addEventListener('input', function () {
    var p = passwordBox.value;
    var hasLength = p.length >= 8;
    var hasUpper  = /[A-Z]/.test(p);
    var hasNumber = /[0-9]/.test(p);
    var hasSymbol = /[^A-Za-z0-9]/.test(p);

    // Score: 1 point per rule met, plus bonuses for being longer or mixing number AND symbol
    var score = (hasLength ? 1 : 0) + (hasUpper ? 1 : 0) + ((hasNumber || hasSymbol) ? 1 : 0);
    if (p.length >= 12) score++;
    if (hasNumber && hasSymbol) score++;

    var valid = hasLength && hasUpper && (hasNumber || hasSymbol);
    var label = 'Weak', color = '#B91C1C', width = '33%';
    if (valid && score >= 5)  { label = 'Strong'; color = '#2E7D32'; width = '100%'; }
    else if (valid)           { label = 'Medium'; color = '#C9A227'; width = '66%'; }

    if (p === '') { width = '0%'; label = 'Enter a password'; }
    bar.style.width = width;
    bar.style.background = color;
    text.textContent = label;
    passwordBox.setCustomValidity(valid ? '' : 'Password is too weak.');
});
</script>

<?php renderFooter(); ?>
