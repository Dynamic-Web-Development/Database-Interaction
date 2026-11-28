<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
$user_id = (int) $_SESSION['user']['id'];
$vendor = $_SESSION['user']['role']=='vendor';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $vendor) {
    $id = (int) ($_POST['id'] ?? 0);
    $next = $_POST['status'] ?? '';
    $sql = "SELECT oi.*,o.fulfillment FROM order_items oi
            JOIN products p ON p.id=oi.product_id
            JOIN orders o ON o.id=oi.order_id
            WHERE oi.id=$id AND p.vendor_id=$user_id";
    $res = mysqli_query($conn, $sql);
    $item = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if ($item) {
        $choices = [
            'Pending' => ['Vendor accepted', 'Discarded'],
            'Vendor accepted' => ['Ready for delivery'],
            'Ready for delivery' => $item['fulfillment'] == 'collection' ? ['Delivered'] : ['Shipped'],
            'Shipped' => ['Delivered']
        ];
        if (in_array($next, $choices[$item['status']] ?? [])) {
            $sql = "UPDATE order_items SET status='$next' WHERE id=$id";
            if (mysqli_query($conn, $sql)) {
                if ($next == 'Discarded') {
                    $quantity = (int) $item['quantity'];
                    $product_id = (int) $item['product_id'];
                    mysqli_query($conn, "UPDATE products SET stock=stock+$quantity WHERE id=$product_id");
                }
                $_SESSION['msg'] = 'Order status updated.';
            } else {
                $_SESSION['msg'] = 'Order status could not be saved.';
            }
        } else {
            $_SESSION['msg'] = 'Choose the next order status.';
        }
    }
    header('Location: ./orders.php');
    exit;
}
$where=$vendor?"p.vendor_id=$user_id":"o.customer_id=$user_id";
$sql="SELECT oi.*,o.created_at,o.fullname,o.fulfillment,o.phone,o.address,p.title,p.image FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN products p ON p.id=oi.product_id WHERE $where ORDER BY o.created_at DESC,oi.id DESC";
$res=mysqli_query($conn,$sql);
$page_title = 'Orders';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Dashboard</a> › <?php echo $vendor?'Order Requests':'Order Status'; ?></div>
<div class="dashboard-heading"><div><h1><?php echo $vendor?'Product Order Requests':'Order Status Tracking'; ?></h1><p><?php echo $vendor?'Accept or discard requests and update order progress.':'View your orders and delivery progress.'; ?></p></div><a class="btn" href="./dashboard.php">Dashboard</a></div>
<section class="outline-box order-list">
<?php if ($vendor): ?><div class="vendor-order-head"><span>Product / Order</span><span>Customer</span><span>Amount</span><span>Action</span></div><?php endif; ?>
<?php while ($row=mysqli_fetch_array($res,MYSQLI_ASSOC)): ?>
    <article class="order-row <?php echo $vendor?'vendor-order-row':''; ?>">
        <div class="table-product"><img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""><div><h2><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h2><p>#ORD-<?php echo $row['order_id']; ?> · <?php echo $row['quantity']; ?> item(s)</p><small><?php echo $row['created_at']; ?></small></div></div>
        <?php if ($vendor): ?><div><p><?php echo htmlspecialchars($row['fullname'], ENT_QUOTES, 'UTF-8'); ?></p><small><?php echo htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8'); ?><br><?php echo htmlspecialchars($row['address'], ENT_QUOTES, 'UTF-8'); ?></small></div><div>Rs.<?php echo number_format($row['quantity']*$row['unit_price'],2); ?><p class="status"><?php echo $row['status']; ?></p></div>
        <form method="POST" class="status-form"><input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <?php if ($row['status']=='Pending'): ?><button name="status" value="Vendor accepted">Accept</button><button name="status" value="Discarded">Discard</button>
        <?php else: $choices=['Vendor accepted'=>['Ready for delivery'],'Ready for delivery'=>($row['fulfillment']=='collection'?['Delivered']:['Shipped']),'Shipped'=>['Delivered']]; if (isset($choices[$row['status']])): ?><label class="sr-only" for="status-<?php echo $row['id']; ?>">Next Status</label><select id="status-<?php echo $row['id']; ?>" name="status"><?php foreach ($choices[$row['status']] as $value): ?><option><?php echo $value; ?></option><?php endforeach; ?></select><button>Update Status</button><?php endif; endif; ?></form>
        <?php else: ?><span class="status black"><?php echo $row['status']; ?></span><div><a href="./tracking.php?id=<?php echo $row['order_id']; ?>">Track Order</a><br><a href="./product.php?id=<?php echo $row['product_id']; ?>">View Product Details</a></div><?php endif; ?>
    </article>
<?php endwhile; ?>
<?php if (mysqli_num_rows($res)==0): ?><p class="empty-state">No orders yet.</p><?php endif; ?>
</section>
<?php include('./footer.php'); ?>
