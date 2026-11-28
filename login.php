<?php
session_start();
include_once('./db.php');
$error = '';
$role = ($_GET['role'] ?? 'customer') == 'vendor' ? 'vendor' : 'customer';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $login_name = mysqli_real_escape_string($conn, $username);
    $pwd = $_POST['password'] ?? '';
    $sql = "SELECT * FROM users WHERE username='$login_name' OR email='$login_name'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if ($row && password_verify($pwd, $row['password'])) {
        $role = $row['role'];
        unset($row['password']);
        $_SESSION['user'] = $row;
        // Remember the email only, never the password.
        if (isset($_POST['remember'])) {
            setcookie('remember_email', $row['email'], time() + 2592000, '/HamroPosaak/');
        } else {
            setcookie('remember_email', '', time() - 3600, '/HamroPosaak/');
        }
        header('Location: ' . (!empty($_SESSION['cart']) && $role == 'customer' ? './checkout.php' : './dashboard.php'));
        exit;
    } else {
        $error = 'Username/email or password is incorrect.';
    }
}
$page_title = 'Login';
$auth_page = true;
include('./header.php');
?>
<div class="form-box login-box">
    <h1 class="form-title">Sign In</h1>
    <form action="" method="POST" name="user_form" novalidate>

        <p class="error" role="alert"><?php echo $error; ?></p>
        <div class="field-group">
            <label for="username">Username or E-mail</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_COOKIE['remember_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Username or E-mail" required>
        </div>
        <div class="field-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="" placeholder="Password" required>
        </div>
        <div class="field-group inline-check"><input type="checkbox" id="remember" name="remember" value="1"><label for="remember">Remember login credentials.</label></div>
        <button type="submit" name="submit" class="wide black">Login</button>
    </form>
    <hr>
    <p class="note">Don't you have an account? <a href="./register.php?role=<?php echo $role; ?>">Register Now</a></p>
    <hr><a href="./forgot-password.php">Forgot Password?</a>
    <hr>
<a href="./index.php" class="text-link">Back to Home</a>
    <p class="auth-copyright">© 2026 HamroPosaak<br>Clothes that both men and women can wear</p>
</div>
<?php include('./footer.php'); ?>