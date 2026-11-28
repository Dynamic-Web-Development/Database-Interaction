<?php
$is_vendor = isset($_SESSION['user']) && $_SESSION['user']['role'] == 'vendor';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | HamroPosaak</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body class="<?php echo $auth_page ? 'auth-page' : ''; ?>">
<?php if (!$auth_page): ?>
    <header class="site-header <?php echo $is_vendor ? 'vendor-header' : ''; ?>">
        <a class="logo" href="<?php echo $is_vendor ? './dashboard.php' : './index.php'; ?>">Hamro<span>Posaak</span></a>
        <nav aria-label="<?php echo $is_vendor ? 'Vendor navigation' : 'Main navigation'; ?>">
            <?php if ($is_vendor): ?>
                <a href="./dashboard.php">Dashboard</a>
                <a href="./list.php">Products</a>
                <a href="./orders.php">Orders</a>
                <a href="./report.php">Reports</a>
                <a href="./profile.php">Business Details</a>
            <?php else: ?>
                <a href="./index.php">Home</a>
                <a href="./products.php">Products</a>
                <a href="./products.php#filters">Categories</a>
                <a href="./products.php?sort=recent">Collections</a>
                <a href="./register.php?role=vendor">Become a Vendor</a>
                <a href="./about.php#help">Help &amp; Support</a>
                <a href="./about.php">About Us</a>
            <?php endif; ?>
        </nav>
        <?php if (!$is_vendor): ?>
            <form class="header-search" method="GET" action="./products.php">
                <input type="search" name="q" aria-label="Search products" placeholder="⌕ Search...">
            </form>
            <a class="icon-link" href="./cart.php" aria-label="Shopping cart">
                <img src="./assets/icons/cart-fill.svg" alt="" width="26" height="26">
                <span class="cart-count"><?php echo array_sum($_SESSION['cart'] ?? []); ?></span>
            </a>
        <?php endif; ?>
        <details class="account-menu">
            <summary aria-label="Account menu" title="Account"><img src="./assets/icons/person-fill.svg" alt="" width="26" height="26"></summary>
            <div class="account-links">
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="./dashboard.php">Dashboard</a>
                    <a href="./orders.php">Orders</a>
                    <a href="./report.php">Reports</a>
                    <?php if ($is_vendor): ?><a href="./list.php">My Products</a><?php endif; ?>
                    <a href="./profile.php"><?php echo $is_vendor ? 'Business Details' : 'Edit Profile'; ?></a>
                    <form action="./logout.php" method="POST"><button type="submit">Logout</button></form>
                <?php else: ?>
                    <a href="./login.php">Login</a>
                    <a href="./register.php">Register</a>
                <?php endif; ?>
            </div>
        </details>
    </header>
<?php endif; ?>
<main>
<?php if (isset($_SESSION['msg'])): ?>
    <p class="notify" role="status"><?php echo $_SESSION['msg']; ?></p>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>
