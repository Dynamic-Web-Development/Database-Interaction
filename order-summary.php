<?php foreach ($cart_products as $summary_row): ?>
<div class="summary-row"><img src="<?php echo $summary_row['image']; ?>" alt=""><span><?php echo $summary_row['title']; ?> × <?php echo $summary_row['quantity']; ?></span><strong>Rs.<?php echo number_format($summary_row['price']*$summary_row['quantity'],2); ?></strong></div>
<?php endforeach; ?>
