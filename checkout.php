<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
if ($_SESSION['user']['role'] != 'customer') {
    header('Location: ./dashboard.php');
    exit;
}
if (empty($_SESSION['cart'])) {
    header('Location: ./cart.php');
    exit;
}
$error = '';
$customer = $_SESSION['user'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $fulfillment = $_POST['fulfillment'] ?? '';
    foreach (['city', 'district', 'postal', 'landmark', 'country'] as $part) {
        if (!empty($_POST[$part])) $address .= ', ' . trim($_POST[$part]);
    }
    if (!$fullname || strlen($fullname) > 100 || $phone == '' || strlen($phone) > 30 || !in_array($fulfillment, ['delivery', 'collection']) || ($fulfillment == 'delivery' && !trim($_POST['address'] ?? '')) || strlen($address) > 255) {
        $error = 'Enter a name, valid phone and delivery address, or choose collection.';
    } else {
        $_SESSION['checkout'] = ['fullname' => $fullname, 'phone' => $phone, 'address' => $fulfillment == 'collection' ? 'Collect from vendor store' : $address, 'fulfillment' => $fulfillment];
        header('Location: ./payment.php');
        exit;
    }
}
$cart_products = [];
$total = 0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    $id = (int) $id;
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if ($row) {
        $row['quantity'] = $quantity;
        $cart_products[] = $row;
        $total += $row['price'] * $quantity;
    }
}

$page_title = 'Checkout';
$auth_page = false;
include('./header.php');
?>
<div class="section-ribbon">Checkout</div>
<form method="POST" action="" class="shopping-layout checkout-layout">

    <section class="outline-box shipping-box">
        <h1>Shipping/Billing Address</h1>
        <p class="error" role="alert"><?php echo $error; ?></p>
        <div class="field-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($customer['fullname'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="100" required>
        </div>
        <div class="field-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email'], ENT_QUOTES, 'UTF-8'); ?>" readonly required>
        </div>
        <div class="field-group">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="30" required>
        </div>
        <div class="field-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="200">
        </div>
        <div class="field-group">
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="" maxlength="40">
        </div>
        <div class="field-group">
            <label for="district">District</label>
            <input type="text" id="district" name="district" value="" maxlength="40">
        </div>
        <div class="field-group">
            <label for="postal">Postal Code</label>
            <input type="text" id="postal" name="postal" value="" maxlength="12">
        </div>
        <div class="field-group">
            <label for="landmark">Landmark</label>
            <input type="text" id="landmark" name="landmark" value="" maxlength="60">
        </div>
        <div class="field-group">
            <label for="country">Country</label>
            <input type="text" id="country" name="country" value="Nepal" maxlength="30">
        </div>
        <h2>Delivery Options</h2><label class="check-line"><input type="radio" name="fulfillment" value="delivery" checked>Delivery</label><label class="check-line"><input type="radio" name="fulfillment" value="collection">Collection</label>
        <h2>Payment Method</h2><span class="btn selected">Cash on Delivery</span>
        <p class="small-note">For collection, pay at the vendor store.</p>
    </section>
    <aside class="order-summary">
        <h2>Order Summary</h2><?php include('./order-summary.php'); ?><p>Delivery fee: Rs.0.00</p>
        <p class="summary-total">Total Rs.<?php echo number_format($total, 2); ?></p><button type="submit" class="wide">Continue to Payment</button>
    </aside>
</form>
<?php include('./footer.php'); ?>