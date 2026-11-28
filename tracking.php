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
$id=(int) ($_GET['id'] ?? 0);
$customer_id=(int)$_SESSION['user']['id'];
$res=mysqli_query($conn,"SELECT * FROM orders WHERE id=$id AND customer_id=$customer_id");
$order=mysqli_fetch_array($res,MYSQLI_ASSOC);
if (!$order) {
    $_SESSION['msg'] = 'Order not found.';
    header('Location: ./orders.php');
    exit;
}
$sql="SELECT oi.*,p.title,p.image,u.business_name FROM order_items oi JOIN products p ON p.id=oi.product_id JOIN users u ON u.id=p.vendor_id WHERE order_id=$id";
$res=mysqli_query($conn,$sql);
$page_title = 'Order Tracking';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Dashboard</a> › <a href="./orders.php">My Orders</a> › Order #<?php echo $id; ?></div>
<div class="dashboard-heading"><h1>Order Tracking</h1><span><?php echo $order['created_at']; ?></span></div>
<?php while ($row=mysqli_fetch_array($res,MYSQLI_ASSOC)): ?>
<section class="outline-box tracking-box"><h2><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h2><p class="tracking-status">Current status: <?php echo $row['status']; ?></p>
    <?php $steps = ['Vendor accepted', 'Ready for delivery']; if ($order['fulfillment'] == 'delivery') $steps[] = 'Shipped'; $steps[] = 'Delivered'; $position=array_search($row['status'],$steps); ?>
    <ol class="tracking-steps"><?php foreach ($steps as $index=>$step): ?><li class="<?php echo $position!==false && $index<=$position?'completed':''; ?> <?php echo $step==$row['status']?'current':''; ?>"><span class="step-dot"></span><span><?php echo $step; ?></span></li><?php endforeach; ?></ol>
</section>
<section class="outline-box tracking-detail"><div class="section-title"><h2>Order Details</h2><span><?php echo htmlspecialchars($row['business_name'], ENT_QUOTES, 'UTF-8'); ?></span></div><p>Quantity: <?php echo $row['quantity']; ?> · Total Rs.<?php echo number_format($row['quantity']*$row['unit_price'],2); ?></p><p><?php echo ucfirst($order['fulfillment']).': '.$order['address']; ?></p><p>Payment: <?php echo $order['payment_method']; ?></p><div class="tracking-bottom"><span><?php echo $order['fullname'].' · '.$order['phone']; ?></span><a class="btn black" href="./about.php#help">Contact Support</a></div></section>
<?php endwhile; ?>
<?php include('./footer.php'); ?>
