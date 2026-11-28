<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
$user_id=(int)$_SESSION['user']['id'];
$vendor=$_SESSION['user']['role']=='vendor';
$period=$_GET['period'] ?? 'month';
$today=date('Y-m-d');
if ($period=='day') $start=$today;
elseif ($period=='week') $start=date('Y-m-d',strtotime('monday this week'));
elseif ($period=='custom') $start=$_GET['start'] ?? $today;
else $start=date('Y-m-01');
$end=$period=='custom'?($_GET['end'] ?? $today):$today;
if (!strtotime($start) || !strtotime($end) || $start > $end) {
    $_SESSION['msg'] = 'Choose a valid start and end date.';
    header('Location: ./report.php');
    exit;
}
$start = date('Y-m-d', strtotime($start));
$end = date('Y-m-d', strtotime($end));
$until=date('Y-m-d',strtotime($end.' +1 day'));
$where=$vendor?"p.vendor_id=$user_id":"o.customer_id=$user_id";
$sql="SELECT oi.*,o.created_at,p.title FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN products p ON p.id=oi.product_id WHERE $where AND o.created_at>='$start' AND o.created_at<'$until' ORDER BY o.created_at DESC";
$res=mysqli_query($conn,$sql);
$units=0; $sold=0; $amount=0;
while ($row=mysqli_fetch_array($res,MYSQLI_ASSOC)) {
    $units+=$row['quantity'];
    if ($row['status']=='Delivered') { $sold+=$row['quantity']; $amount+=$row['quantity']*$row['unit_price']; }
}
if ($vendor) {
    $count_res=mysqli_query($conn,"SELECT COUNT(*) AS total FROM products WHERE vendor_id=$user_id AND created_at>='$start' AND created_at<'$until'");
    $added=mysqli_fetch_array($count_res,MYSQLI_ASSOC)['total'];
    $view_res=mysqli_query($conn,"SELECT p.title,COUNT(v.id) AS views FROM products p LEFT JOIN product_views v ON v.product_id=p.id AND v.viewed_at>='$start' AND v.viewed_at<'$until' WHERE p.vendor_id=$user_id GROUP BY p.id,p.title ORDER BY views DESC LIMIT 5");
    $viewed=mysqli_fetch_array($view_res,MYSQLI_ASSOC);
}
$page_title = 'Report';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Dashboard</a> › <?php echo $vendor?'Vendor':'Customer'; ?> Report</div>
<?php if (!$vendor): ?><div class="dashboard-heading"><div><h1>Customer Report</h1><p>Your orders and transaction history</p></div><a class="btn" href="./dashboard.php">Dashboard</a></div><?php endif; ?>
<form method="GET" class="report-filters"><div class="date-tabs">
<?php foreach (['day'=>'Daily','week'=>'Weekly','month'=>'Monthly','custom'=>'Custom Date Range'] as $value=>$label): ?><button name="period" value="<?php echo $value; ?>" class="<?php echo $period==$value?'selected':''; ?>"><?php echo $label; ?></button><?php endforeach; ?>
</div><div class="custom-dates"><label for="start">From</label><input type="date" name="start" id="start" value="<?php echo $start; ?>"><label for="end">To</label><input type="date" name="end" id="end" value="<?php echo $end; ?>"><small><?php echo $start.' to '.$end; ?></small></div></form>
<div class="report-rule"></div>
<section class="<?php echo $vendor?'outline-box vendor-report-box':'customer-report-box'; ?>">
<?php if ($vendor): ?>
<div class="report-stats"><article class="stat-box"><span>Products Added</span><strong><?php echo $added; ?></strong></article><article class="stat-box"><span>Products Sold</span><strong><?php echo $sold; ?></strong></article><article class="stat-box"><span>Most Viewed Product</span><strong class="stat-product"><?php echo $viewed?$viewed['title']:'No products'; ?></strong><small><?php echo $viewed?$viewed['views']:0; ?> views in range</small></article><article class="stat-box"><span>Total Sales</span><strong>Rs.<?php echo number_format($amount,2); ?></strong></article></div>
<?php else: ?><article class="stat-box customer-order-count"><span>Total Products Ordered</span><strong><?php echo $units; ?></strong></article><?php endif; ?>
<div class="table-wrap <?php echo !$vendor?'outline-box':''; ?>"><table cellspacing="0" cellpadding="6"><thead><tr><th>Order / Date</th><th>Product</th><th>Quantity</th><th>Transaction Amount / Status</th></tr></thead><tbody>
<?php mysqli_data_seek($res, 0); while ($row=mysqli_fetch_array($res, MYSQLI_ASSOC)): ?><tr><td>#<?php echo $row['order_id']; ?><small><?php echo $row['created_at']; ?></small></td><td><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo $row['quantity']; ?></td><td>Rs.<?php echo number_format($row['unit_price']*$row['quantity'],2); ?><small><?php echo $row['status']; ?></small></td></tr><?php endwhile; ?>
<?php if (mysqli_num_rows($res) == 0): ?><tr><td colspan="4">No transactions in the selected date range.</td></tr><?php endif; ?>
</tbody></table></div>
<?php if ($vendor): ?><details class="most-viewed"><summary>View most viewed products</summary><?php if ($viewed) { mysqli_data_seek($view_res,0); } while ($row=mysqli_fetch_array($view_res,MYSQLI_ASSOC)): ?><p><?php echo $row['title'].' — '.$row['views'].' views'; ?></p><?php endwhile; ?></details><?php endif; ?>
<p class="small-note">Sales totals count delivered items.</p>
</section>
<?php include('./footer.php'); ?>
