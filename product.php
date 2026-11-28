<?php
session_start();
include_once('./db.php');
$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT p.*,c.name AS category,u.business_name,u.phone AS vendor_phone,u.address AS vendor_address
        FROM products p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.vendor_id
        WHERE p.id=$id AND p.active=1";
$res = mysqli_query($conn, $sql);
$product = mysqli_fetch_array($res, MYSQLI_ASSOC);
if (!$product) {
    $_SESSION['msg'] = 'Product not found.';
    header('Location: ./products.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user'])) { header('Location: ./login.php'); exit; }
    if ($_SESSION['user']['role'] != 'customer') { header('Location: ./dashboard.php');
    exit; }
    $customer_id = (int) $_SESSION['user']['id'];
        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating >= 1 && $rating <= 5 && $comment != '' && strlen($comment) <= 1000) {
            $comment = mysqli_real_escape_string($conn, $comment);
            $sql = "INSERT INTO reviews (customer_id,product_id,rating,comment) VALUES ($customer_id,$id,$rating,'$comment') ON DUPLICATE KEY UPDATE rating=$rating,comment='$comment'";
            mysqli_query($conn, $sql);
            $_SESSION['msg'] = 'Your review was saved.';
        } else {
            $_SESSION['msg'] = 'Enter a rating of 1–5 and a review comment.';
        }
    header('Location: ./product.php?id=' . $id);
    exit;
}
mysqli_query($conn, "UPDATE products SET views=views+1 WHERE id=$id");
mysqli_query($conn, "INSERT INTO product_views (product_id) VALUES ($id)");
$res = mysqli_query($conn, "SELECT COALESCE(AVG(rating),0) AS rating,COUNT(*) AS total FROM reviews WHERE product_id=$id");
$rating_row = mysqli_fetch_array($res, MYSQLI_ASSOC);
$category_id = (int) $product['category_id'];
$gallery_res = mysqli_query($conn, "SELECT id,title,image FROM products WHERE active=1 AND category_id=$category_id LIMIT 4");
$review_res = mysqli_query($conn, "SELECT r.*,u.fullname FROM reviews r JOIN users u ON u.id=r.customer_id WHERE product_id=$id ORDER BY created_at DESC");
$page_title = 'Product Details';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./index.php">Home</a> › <a href="./products.php">Products</a> › <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?></div>
<div class="product-detail-layout">
    <section>
        <img class="product-main-image" src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>">
        <div class="gallery-strip"><button type="button" data-scroll-gallery="-1" aria-label="Previous images">‹</button><div class="gallery-images">
            <?php while ($row = mysqli_fetch_array($gallery_res, MYSQLI_ASSOC)): ?><a href="./product.php?id=<?php echo $row['id']; ?>"><img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>"></a><?php endwhile; ?>
        </div><button type="button" data-scroll-gallery="1" aria-label="Next images">›</button></div>
    </section>
    <section class="product-info">
        <h1 class="grey-line"><?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="grey-line short">Rating <?php echo number_format($rating_row['rating'],1); ?>/5 (<?php echo $rating_row['total']; ?> reviews)</p>
        <p class="grey-line medium">Vendor: <?php echo htmlspecialchars($product['business_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="grey-line price-block">Price: Rs.<?php echo number_format($product['price'],2); ?><br><small><?php echo $product['stock']; ?> in stock</small></p>
        <hr>
        <div class="description-box"><h2>Product Description</h2><p><?php echo nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')); ?></p><h2>About the Product</h2><ul><li>Category: <?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></li><li>Contact: <?php echo htmlspecialchars($product['vendor_phone'], ENT_QUOTES, 'UTF-8'); ?></li><li>Collection: <?php echo htmlspecialchars($product['vendor_address'], ENT_QUOTES, 'UTF-8'); ?></li></ul></div>
        <hr>
        <form action="./cart.php" method="POST" class="buy-form">
            <input type="hidden" name="id" value="<?php echo $id; ?>"><label for="quantity">Quantity</label><input type="number" name="quantity" id="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1" required>
            <button name="action" value="buy" <?php echo $product['stock']<1?'disabled':''; ?>>Buy Now</button><button name="action" value="add" <?php echo $product['stock']<1?'disabled':''; ?>>Add to Cart</button>
        </form>

    </section>
</div>
<h2 class="section-ribbon">Customer Reviews</h2>
<?php while ($row = mysqli_fetch_array($review_res, MYSQLI_ASSOC)): ?>
    <article class="review-card"><div><strong><?php echo htmlspecialchars($row['fullname'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo $row['rating']; ?>/5 · <?php echo $row['created_at']; ?></p><p><?php echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8'); ?></p></div></article>
<?php endwhile; ?>
<details class="review-form" id="review"><summary class="btn">Write a Review</summary>
    <form method="POST"><div class="field-group">
    <label for="rating">Rating (1–5)</label>
    <input type="number" id="rating" name="rating" value="5" min="1" max="5" required>
</div><label for="comment">Your review</label><textarea name="comment" id="comment" maxlength="1000" required></textarea><button type="submit">Save Review</button></form>
</details>
<?php include('./footer.php'); ?>
