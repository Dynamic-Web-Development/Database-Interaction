<?php
session_start();
include_once('./db.php');
if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'vendor') {
    header('Location: ./dashboard.php');
    exit;
}
$sql = "SELECT p.*,c.name AS category,u.business_name FROM products p
        JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.vendor_id
        WHERE p.active=1 AND p.stock>0 ORDER BY p.created_at DESC,p.id DESC";
$res = mysqli_query($conn, $sql);
$page_title = 'Home';
$auth_page = false;
include('./header.php');
?>
<section class="home-banner">
    <img src="./assets/collection-banner.jpg" alt="A coordinated casual outfit with denim and a jacket">
    <div class="banner-copy"><small>HAMROPOSAAK COLLECTION</small><h1>Unisex style. For everyone.</h1><p>Shared styles. Everyday shirts, tees and hoodies for men and women.</p></div>
    <a class="btn black" href="./products.php">Shop Now</a>
</section>
<div class="filter-tabs">
    <a href="./products.php?sort=recent">Recent Products</a><a href="./products.php?sort=viewed">Popular Products</a>
    <a href="./products.php?sort=purchased">Most Purchased</a><a href="./products.php?sort=viewed">Most Viewed</a>
    <a href="./products.php?sort=recommended">Recommended</a><a href="./products.php">All Products</a>
</div>
<div class="grid-title"><h1>Recently Added</h1></div>
<?php include('./product-cards.php'); ?>
<?php include('./footer.php'); ?>
