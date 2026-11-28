<?php
session_start();
include_once('./db.php');
$q = trim($_GET['q'] ?? '');
$search = mysqli_real_escape_string($conn, $q);
$category = (int) ($_GET['category'] ?? 0);
$selected = array_filter(array_map('intval', (array) ($_GET['categories'] ?? [])));
if ($category > 0) $selected = [$category];
$sort = $_GET['sort'] ?? 'recent';
$sort_options = ['recent' => 'p.created_at DESC,p.id DESC', 'low' => 'p.price ASC', 'high' => 'p.price DESC', 'viewed' => 'p.views DESC', 'purchased' => 'sold DESC', 'recommended' => 'rating DESC,p.views DESC'];
$order_by = $sort_options[$sort] ?? $sort_options['recent'];
$min = max(0, (float) ($_GET['min'] ?? 0));
$max = (float) ($_GET['max'] ?? 0);
$sql = "SELECT p.*,c.name AS category,u.business_name,
        (SELECT COALESCE(SUM(quantity),0) FROM order_items WHERE product_id=p.id AND status='Delivered') AS sold,
        (SELECT COALESCE(AVG(rating),0) FROM reviews WHERE product_id=p.id) AS rating
        FROM products p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.vendor_id
        WHERE p.active=1 AND p.stock>0 AND (p.title LIKE '%$search%' OR p.description LIKE '%$search%') AND p.price >= $min";
if ($selected) $sql .= ' AND p.category_id IN (' . implode(',', $selected) . ')';
if ($max > 0) $sql .= " AND p.price <= $max";
$sql .= " ORDER BY $order_by";
$res = mysqli_query($conn, $sql);
$category_res = mysqli_query($conn, 'SELECT * FROM categories ORDER BY id');
$page_title = 'Products';
$auth_page = false;
include('./header.php');
?>
<div class="catalog-layout">
    <aside class="filter-box" id="filters">
        <form action="" method="GET">
            <h1>Filters</h1>
            <input type="search" name="q" placeholder="Search products" aria-label="Product search" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
            <h2>Categories</h2>
            <?php while ($category_row = mysqli_fetch_array($category_res, MYSQLI_ASSOC)): ?>
                <label class="check-line"><input type="checkbox" name="categories[]" value="<?php echo $category_row['id']; ?>" <?php echo in_array($category_row['id'], $selected) ? 'checked' : ''; ?>><?php echo htmlspecialchars($category_row['name'], ENT_QUOTES, 'UTF-8'); ?></label>
            <?php endwhile; ?>
            <h2>Price</h2>
            <label>Minimum Rs.<input type="number" name="min" min="0" value="<?php echo $min; ?>"></label>
            <label>Maximum Rs.<input type="number" name="max" min="0" value="<?php echo $max ?: ''; ?>"></label>
            <h2>Sort By</h2>
            <?php foreach (['recent' => 'Recent Products', 'low' => 'Price: Low to High', 'high' => 'Price: High to Low', 'viewed' => 'Most Viewed / Popular', 'purchased' => 'Most Purchased', 'recommended' => 'Recommended'] as $value => $label): ?>
                <label class="check-line"><input type="radio" name="sort" value="<?php echo $value; ?>" <?php echo $sort == $value ? 'checked' : ''; ?>><?php echo $label; ?></label>
            <?php endforeach; ?>
            <button type="submit">Apply Filters</button> <a href="./products.php">Clear</a>
        </form>
    </aside>
    <section class="catalog-results">
        <?php if (mysqli_num_rows($res) == 0): ?><p>No products match your search.</p><?php endif; ?>
        <?php include('./product-cards.php'); ?>
    </section>
</div>
<?php include('./footer.php'); ?>