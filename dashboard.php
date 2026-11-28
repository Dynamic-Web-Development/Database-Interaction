<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
$user_id = (int)$_SESSION['user']['id'];
$customer = $_SESSION['user'];
$vendor = $customer['role'] == 'vendor';
if ($vendor) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE vendor_id=$user_id");
    $product_count = mysqli_fetch_array($res, MYSQLI_ASSOC)['total'];
    $res = mysqli_query($conn, "SELECT COALESCE(SUM(oi.quantity),0) AS sold,COALESCE(SUM(oi.quantity*oi.unit_price),0) AS earned FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE p.vendor_id=$user_id AND oi.status='Delivered'");
    $stats = mysqli_fetch_array($res, MYSQLI_ASSOC);
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE p.vendor_id=$user_id AND oi.status='Pending'");
    $pending = mysqli_fetch_array($res, MYSQLI_ASSOC)['total'];
    $recent_res = mysqli_query($conn, "SELECT p.title,oi.quantity,oi.unit_price,oi.status,o.id AS order_id FROM order_items oi JOIN products p ON p.id=oi.product_id JOIN orders o ON o.id=oi.order_id WHERE p.vendor_id=$user_id ORDER BY o.id DESC LIMIT 3");
} else {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE customer_id=$user_id");
    $order_count = mysqli_fetch_array($res, MYSQLI_ASSOC)['total'];
    $res = mysqli_query($conn, "SELECT COALESCE(SUM(oi.quantity),0) AS units,COALESCE(SUM(CASE WHEN oi.status NOT IN ('Delivered','Discarded') THEN 1 ELSE 0 END),0) AS in_progress,COALESCE(SUM(CASE WHEN oi.status='Delivered' THEN oi.quantity*oi.unit_price ELSE 0 END),0) AS spent FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.customer_id=$user_id");
    $stats = mysqli_fetch_array($res, MYSQLI_ASSOC);
    $recent_res = mysqli_query($conn, "SELECT oi.*,p.title,p.image,o.created_at FROM order_items oi JOIN products p ON p.id=oi.product_id JOIN orders o ON o.id=oi.order_id WHERE o.customer_id=$user_id ORDER BY o.id DESC LIMIT 3");
}
$page_title = 'Dashboard';
$auth_page = false;
include('./header.php');
?>
<?php if ($vendor): ?>
    <div class="breadcrumb">Vendor Dashboard</div>
    <div class="dashboard-heading">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($customer['fullname'], ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?php echo htmlspecialchars($customer['business_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div><a class="btn" href="./profile.php">Manage Business</a>
    </div>
    <div class="vendor-stats">
        <article class="stat-box"><span>Products Added</span><strong><?php echo $product_count; ?></strong><a href="./list.php">Manage Products</a></article>
        <article class="stat-box"><span>Products Sold</span><strong><?php echo $stats['sold']; ?></strong><a href="./report.php">View Reports</a></article>
        <article class="stat-box"><span>Order Requests</span><strong><?php echo $pending; ?></strong><a href="./orders.php">View Requests</a></article>
    </div>
    <section class="outline-box">
        <div class="section-title">
            <h2>Recent Orders</h2><a href="./orders.php">View All Orders</a>
        </div>
        <?php while ($row = mysqli_fetch_array($recent_res, MYSQLI_ASSOC)): ?><p class="recent-vendor-order">#<?php echo $row['order_id']; ?> · <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?> × <?php echo $row['quantity']; ?> <span><?php echo $row['status']; ?></span></p><?php endwhile; ?>
        <?php if (mysqli_num_rows($recent_res) == 0): ?><p>No orders yet. Add products to get started.</p><?php endif; ?>
    </section>
<?php else: ?>
    <section class="customer-welcome">
        <div>
            <h1>Welcome Back, <?php echo htmlspecialchars($customer['fullname'], ENT_QUOTES, 'UTF-8'); ?>!</h1>
            <p>Manage your active orders and account details in one place.</p>
        </div>
        <div><a class="btn" href="./profile.php">Edit Profile</a><a class="btn black" href="./about.php#help">Support Center</a></div>
    </section>
    <div class="customer-stats">
        <article class="stat-box"><span>TOTAL ORDERS</span>
            <div><strong><?php echo $order_count; ?></strong> <a href="./orders.php">View History</a></div>
        </article>
        <article class="stat-box"><span>IN PROGRESS / SHIPMENTS</span>
            <div><strong><?php echo $stats['in_progress']; ?></strong> <a href="./orders.php">Track All</a></div>
        </article>
        <article class="stat-box"><span>PRODUCTS ORDERED</span>
            <div><strong><?php echo $stats['units']; ?></strong> <a href="./report.php">View Items</a></div>
        </article>
        <article class="stat-box"><span>TOTAL SPENT</span>
            <div><strong>Rs.<?php echo number_format($stats['spent'], 2); ?></strong> <a href="./report.php">View Report</a></div>
        </article>
    </div>
    <div class="customer-dashboard-layout">
        <section>
            <div class="section-title">
                <h2>Recent Orders</h2><a href="./orders.php">View All Orders</a>
            </div>
            <div class="outline-box recent-orders">
                <?php while ($row = mysqli_fetch_array($recent_res, MYSQLI_ASSOC)): ?><article class="customer-recent-order"><img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div>
                            <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?> <span class="order-id">#ORD-<?php echo $row['order_id']; ?></span></h3>
                            <p><?php echo $row['quantity']; ?> item(s) · Rs.<?php echo number_format($row['quantity'] * $row['unit_price'], 2); ?></p>
                            <p><?php echo $row['created_at']; ?></p>
                        </div>
                        <div><small>STATUS</small>
                            <p class="status"><?php echo $row['status']; ?></p>
                        </div>
                        <div><a href="./tracking.php?id=<?php echo $row['order_id']; ?>">Track Order</a><br><a href="./product.php?id=<?php echo $row['product_id']; ?>#review"><?php echo $row['status'] == 'Delivered' ? 'Write Review' : 'View Product'; ?></a></div>
                    </article><?php endwhile; ?>
                <?php if (mysqli_num_rows($recent_res) == 0): ?><p>No orders yet. <a href="./products.php">Browse Products</a></p><?php endif; ?>
            </div>
        </section>
        <aside>
            <section class="outline-box">
                <div class="section-title">
                    <h2>DEFAULT SHIPPING ADDRESS</h2><a href="./profile.php">Edit</a>
                </div>
                <p><strong><?php echo htmlspecialchars($customer['fullname'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                <p><?php echo $customer['address'] ?: 'Add your shipping address'; ?></p>
                <p>Phone: <?php echo $customer['phone'] ?: 'Not added'; ?></p>
            </section>
            <section class="outline-box">
                <h2>PAYMENT METHOD</h2>
                <hr>
                <p><span class="payment-icon">Rs.</span> Cash on Delivery</p>
                <p>Pay on delivery or collection.</p>
            </section>
            <section class="outline-box black help-box">
                <h2>NEED HELP WITH AN ORDER?</h2>
                <p>Check order progress or ask your vendor about delivery and collection.</p><a class="btn wide" href="./about.php#help">Support Center</a>
            </section>
        </aside>
    </div>
<?php endif; ?>
<?php include('./footer.php'); ?>