<?php
session_start();
include_once('./db.php');
$page_title = 'About Us';
$auth_page = false;
include('./header.php');
?>
<div class="breadcrumb"><a href="./index.php">Home</a> &gt; About Us</div>
<section class="outline-box">
    <h1>About HamroPosaak</h1>
    <p>HamroPosaak is a fashion store where customers can shop for shirts, T-shirts, overshirts and hoodies. Vendors can list their clothing and manage customer orders.</p>
</section>
<section class="outline-box" id="help">
    <h2>Help &amp; Support</h2>
    <p>Add products to your cart and log in to checkout. Choose delivery or collection and pay cash when you receive your order. You can check the order status from your dashboard.</p>
    <p>For product or delivery questions, use the vendor contact details shown on the product page.</p>
</section>
<section class="outline-box" id="privacy">
    <h2>Terms &amp; Conditions</h2>
    <p>Clothes that both men and women can wear. Payment is cash on delivery or collection.</p>
</section>
<section class="outline-box">
    <h2>Image References</h2>
    <p>Product photographs are from the unisex ranges of Stanley/Stella and Neutral. The homepage photograph is by Philippe Wehrli on Unsplash. Full credits are listed in <a href="./Image_References.txt">Image References</a>.</p>
</section>
<?php include('./footer.php'); ?>
