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
$id = (int) ($_GET['id'] ?? 0);
$customer_id = (int) $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$id AND customer_id=$customer_id");
$order = mysqli_fetch_array($res, MYSQLI_ASSOC);
if (!$order) {
    $_SESSION['msg'] = 'Order not found.';
    header('Location: ./orders.php');
    exit;
}
$page_title = 'Order Confirmation';
$auth_page = false;
include('./header.php');
?>
<section class="confirmation-box outline-box"><div class="confirmation-icon" aria-hidden="true">✓</div><h1>Thank You!</h1><h2>Order #<?php echo $order['id']; ?> confirmed</h2><p>Your order has been sent to the vendor.</p><p>Pay on delivery or collection.</p><a class="btn black" href="./tracking.php?id=<?php echo $order['id']; ?>">Track Order</a></section>
<?php include('./footer.php'); ?>
