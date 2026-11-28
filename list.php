<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) {
    header('Location: ./login.php');
    exit;
}
if ($_SESSION['user']['role'] != 'vendor') {
    header('Location: ./dashboard.php');
    exit;
}
$vendor_id = (int) $_SESSION['user']['id'];
$sql = "SELECT p.*,c.name AS category FROM products p JOIN categories c ON c.id=p.category_id WHERE vendor_id=$vendor_id ORDER BY p.id DESC";
$res = mysqli_query($conn, $sql);
$page_title = 'Vendor Product Management';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./dashboard.php">Vendor Dashboard</a> › Product Management</div>
<div class="dashboard-heading"><div><h1>Product Management</h1><p>View and manage your listed products.</p></div><a href="./product-form.php" class="btn">Add New Product</a></div>
<section class="outline-box table-wrap"><table id="dataTable" cellspacing="0" cellpadding="6"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead><tbody>
<?php $i=0; while ($row = mysqli_fetch_array($res, MYSQLI_ASSOC)): $i++; ?>
    <tr><td><div class="table-product"><img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""><span><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?><small><?php echo $row['active']?'Active':'Archived'; ?></small></span></div></td><td><?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?></td><td>Rs.<?php echo number_format($row['price'],2); ?></td><td><?php echo $row['stock']; ?></td><td><div class="table-actions"><a class="btn small-button" href="./edit.php?id=<?php echo $row['id']; ?>">Edit</a><form action="./delete.php" method="POST" data-confirm="Delete this product? Ordered products will be archived."><input type="hidden" name="id" value="<?php echo $row['id']; ?>"><button type="submit" class="small-button">×<span class="sr-only">Delete</span></button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></section>
<?php include('./footer.php'); ?>
