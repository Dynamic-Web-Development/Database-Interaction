<?php
session_start();
include_once('./db.php');
$error = '';
$role = ($_GET['role'] ?? 'customer') == 'vendor' ? 'vendor' : 'customer';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $uname = trim($_POST['username'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $cpwd = $_POST['cpassword'] ?? ($_POST['confirm'] ?? '');
    $business = trim($_POST['business_name'] ?? '');
    $role = ($_POST['role'] ?? '') == 'vendor' ? 'vendor' : 'customer';
    if ($fname == '' || $uname == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $pwd == '' || $pwd != $cpwd || !isset($_POST['agree'])) {
        $error = 'Fill in all fields, use a valid email and matching passwords, and agree to the terms.';
    } elseif (strlen($fname) > 100 || strlen($uname) > 50 || strlen($email) > 150 || strpos($uname, '@') !== false) {
        $error = 'Check the field lengths and enter a username without @.';
    } elseif ($role == 'vendor' && ($business == '' || strlen($business) > 120)) {
        $error = 'Enter your business name.';
    } else {
        // Store the password hash before saving the account.
        $fname = mysqli_real_escape_string($conn, $fname);
        $email = mysqli_real_escape_string($conn, $email);
        $uname = mysqli_real_escape_string($conn, $uname);
        $business = mysqli_real_escape_string($conn, $business);
        $hashPwd = password_hash($pwd, PASSWORD_DEFAULT);
        $sql = "SELECT id FROM users WHERE email='$email' OR username='$uname'";
        $res = mysqli_query($conn, $sql);
        if (mysqli_num_rows($res) > 0) {
            $error = 'This email or username is already registered.';
        } else {
            $sql = "INSERT INTO users (fullname,email,username,password,agree,role,business_name) VALUES ('$fname','$email','$uname','$hashPwd',1,'$role','$business')";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['msg'] = 'Account created. Please log in.';
                header('Location: ./login.php?role=' . $role);
                exit;
            } else {
                $error = 'Account could not be saved.';
            }
        }
    }
}
$page_title = 'Register';
$auth_page = true;
include('./header.php');
?>
<div class="form-box register-box">
    <h1 class="form-title">Sign Up</h1>
    <div class="register-tabs"><a class="btn" href="./register.php">Sign up as a Customer</a><a class="btn" href="./register.php?role=vendor">Sign up as a Vendor</a></div>
    <p class="error" role="alert"><?php echo $error; ?></p>
    <form action="" method="POST" name="user_form" novalidate>
        <input type="hidden" name="role" value="<?php echo $role; ?>">
        <div class="field-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="" placeholder="Full Name" maxlength="100" required>
        </div>
        <div class="field-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="Email" maxlength="150" required>
        </div>
        <div class="field-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" maxlength="50" required>
        </div>
        <?php if ($role == 'vendor'): ?><div class="field-group">
                <label for="business_name">Business name</label>
                <input type="text" id="business_name" name="business_name" value="" placeholder="Business name" maxlength="120" required>
            </div><?php endif; ?>
        <div class="field-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="" placeholder="Password" required>
        </div>
        <div class="field-group">
            <label for="cpassword">Confirm Password</label>
            <input type="password" id="cpassword" name="cpassword" value="" placeholder="Confirm Password" required>
        </div>
        <div class="field-group inline-check"><input type="checkbox" name="agree" id="agree" value="1" required><label for="agree">I agree with the <a href="./about.php#privacy">Terms &amp; Conditions</a>.</label></div>
        <button type="submit" name="submit" class="wide black">Register</button>
    </form>
    <hr>
    <p class="note">Already have an account? <a href="./login.php?role=<?php echo $role; ?>">Login Now</a></p>
    <hr><a href="./index.php" class="text-link">Back to Home</a>
    <p class="auth-copyright">© 2026 HamroPosaak<br>Clothes that both men and women can wear</p>
</div>
<?php include('./footer.php'); ?>