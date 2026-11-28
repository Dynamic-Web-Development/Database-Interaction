<div class="product-grid">
<?php while ($row = mysqli_fetch_array($res, MYSQLI_ASSOC)): ?>
    <article class="product-card">
        <a href="./product.php?id=<?php echo $row['id']; ?>"><img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>"></a>
        <h2><a href="./product.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></a></h2>
        <p class="product-price">Price: Rs.<?php echo number_format($row['price'], 2); ?></p>
        <p class="seller"><?php echo htmlspecialchars($row['business_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <span class="product-category"><?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo substr($row['description'],0,55); ?></span>
    </article>
<?php endwhile; ?>
</div>
