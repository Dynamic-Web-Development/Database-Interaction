<?php
session_start();
include_once('./db.php');
$page_title = 'Forgot Password';
$auth_page = true;
include('./header.php');
?>
<div class="form-box">
    <h1>Reset Password</h1>
    <p>Reset the account password through phpMyAdmin on your local XAMPP installation.</p>
    <ol class="reset-steps">
        <li>Open the XAMPP Shell and generate a password hash using this command. Replace <code>NewPassword123</code> with your new password:<br><code>php -r "echo password_hash('NewPassword123', PASSWORD_DEFAULT);"</code></li>
        <li>Copy the complete hash printed by PHP.</li>
        <li>Open <a href="http://localhost/phpmyadmin/">phpMyAdmin</a> and select the <strong>hamroposaak</strong> database.</li>
        <li>Open the <strong>users</strong> table, find your account by email or username, and click <strong>Edit</strong>.</li>
        <li>Paste the hash into the <strong>password</strong> field. Leave the Function dropdown blank and click <strong>Go</strong> to save.</li>
        <li>Return to the login page and sign in with your new password.</li>
    </ol>
    <hr>
    <a href="./login.php">Back to Login</a>
    <p class="auth-copyright">© 2026 HamroPosaak<br>Clothes that both men and women can wear</p>
</div>
<?php include('./footer.php'); ?>
