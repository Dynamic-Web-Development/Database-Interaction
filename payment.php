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
if (empty($_SESSION['cart']) || empty($_SESSION['checkout'])) { header('Location: ./cart.php'); exit; }
$error = '';
$details = $_SESSION['checkout'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $items = [];
    foreach ($_SESSION['cart'] as $id => $quantity) {
        $id = (int) $id;
        $quantity = (int) $quantity;
        $sql = "SELECT * FROM products WHERE id=$id AND active=1";
        $res = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
        if (!$row || $quantity < 1 || $quantity > $row['stock']) {
            $error = 'Check the available quantities in your cart.';
        } else {
            $row['quantity'] = $quantity;
            $items[] = $row;
        }
    }

    if ($error == '') {
        $customer_id = (int) $_SESSION['user']['id'];
        $fullname = mysqli_real_escape_string($conn, $details['fullname']);
        $phone = mysqli_real_escape_string($conn, $details['phone']);
        $address = mysqli_real_escape_string($conn, $details['address']);
        $fulfillment = $details['fulfillment'];

        // Save the order and its items together.
        mysqli_begin_transaction($conn);
        $sql = "INSERT INTO orders (customer_id,fulfillment,fullname,phone,address)
                VALUES ($customer_id,'$fulfillment','$fullname','$phone','$address')";
        $saved = mysqli_query($conn, $sql);
        $order_id = mysqli_insert_id($conn);
        if ($saved) {
            foreach ($items as $row) {
                $id = (int) $row['id'];
                $quantity = (int) $row['quantity'];
                $price = (float) $row['price'];
                $sql = "INSERT INTO order_items (order_id,product_id,quantity,unit_price)
                        VALUES ($order_id,$id,$quantity,$price)";
                if (!mysqli_query($conn, $sql)) $saved = false;
                $sql = "UPDATE products SET stock=stock-$quantity WHERE id=$id";
                if (!mysqli_query($conn, $sql)) $saved = false;
            }
        }
        if ($saved) {
            mysqli_commit($conn);
            unset($_SESSION['cart'], $_SESSION['checkout']);
            header('Location: ./confirmation.php?id=' . $order_id);
            exit;
        } else {
            mysqli_rollback($conn);
            $error = 'Order could not be saved.';
        }
    }
}
$cart_products = [];
$total = 0;
foreach ($_SESSION['cart'] as $id=>$quantity) {
    $id = (int) $id;
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if ($row) { $row['quantity']=$quantity; $cart_products[]=$row; $total += $row['price']*$quantity; }
}

$page_title = 'Payment';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./cart.php">Cart</a> › <a href="./checkout.php">Checkout</a> › Payment</div>
<section class="payment-box">
    <h1 class="payment-heading grey-line">Choose Payment Method</h1>
    <form method="POST">
        <div class="payment-methods outline-box"><label class="payment-choice"><strong>Cash on Delivery</strong><input type="radio" name="payment" value="cod" checked></label><hr><div class="payment-choice"><div class="payment-icon">Rs.</div><p>Pay when your order arrives or when you collect it.<br>No card details are requested.</p></div></div>
        <div class="outline-box payment-total"><span>Total Amount</span><strong>Rs.<?php echo number_format($total,2); ?></strong></div>
        <p class="small-note"><?php echo $details['fullname'].' · '.$details['phone'].' · '.$details['address']; ?></p>
        <p class="error" role="alert"><?php echo $error; ?></p>
        <button type="submit" class="wide black">Place Cash-on-Delivery Order</button>
    </form>
</section>
<?php include('./footer.php'); ?>
