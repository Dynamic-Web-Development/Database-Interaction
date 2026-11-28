<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
$id = (int) $_SESSION['user']['id'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $business = trim($_POST['business_name'] ?? '');
    if ($fullname == '' || $phone == '' || $address == '' || ($_SESSION['user']['role'] == 'vendor' && $business == '')) {
        $error = 'Fill in your name, phone, address and business details.';
    } elseif (strlen($fullname) > 100 || strlen($phone) > 30 || strlen($address) > 255 || strlen($business) > 120) {
        $error = 'The details exceed the allowed field lengths.';
    } else {
        $fullname = mysqli_real_escape_string($conn, $fullname);
        $phone = mysqli_real_escape_string($conn, $phone);
        $address = mysqli_real_escape_string($conn, $address);
        $business = mysqli_real_escape_string($conn, $business);
        $sql="UPDATE users SET fullname='$fullname',phone='$phone',address='$address',business_name='$business' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['msg'] = 'Profile updated.';
        } else {
            $error = 'Profile could not be saved.';
        }
    }
}
$res=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$customer=mysqli_fetch_array($res,MYSQLI_ASSOC);
unset($customer['password']);
$_SESSION['user']=$customer;
$page_title = 'Edit Profile';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Dashboard</a> › Edit Profile</div><div class="form-box"><h1>Edit Profile</h1><p class="error" role="alert"><?php echo $error; ?></p>
<form action="" method="POST" name="user_form">
<div class="field-group">
    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($customer['fullname'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="100" required>
</div>
<div class="field-group">
    <label for="phone">Phone</label>
    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="30" required>
</div>
<div class="field-group">
    <label for="address">Address</label>
    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="255" required>
</div>
<?php if ($customer['role']=='vendor'): ?><div class="field-group">
    <label for="business_name">Business Name</label>
    <input type="text" id="business_name" name="business_name" value="<?php echo htmlspecialchars($customer['business_name'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="120" required>
</div><?php endif; ?>
<button type="submit" name="submit">Save Details</button></form></div>
<?php include('./footer.php'); ?>
